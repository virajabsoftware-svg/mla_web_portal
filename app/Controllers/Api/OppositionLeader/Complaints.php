<?php

namespace App\Controllers\Api\OppositionLeader;

use App\Controllers\BaseController;
use App\Models\User\VoterModel;
use App\Models\User\ComplaintModel;
use App\Models\NotificationModel;
use App\Models\MlaModel;

class Complaints extends BaseController
{
    public function addComplaint()
    {
      $leader = $this->request->oppositionLeader;

      if (!$leader) {
          return $this->response->setJSON([
              'status' => false,
              'message' => 'Unauthorized.'
          ]);
      } 
      
      $mlaModel = new MlaModel();

      $mla = $mlaModel
          ->where('constituency_id', $leader['constituency_id'])
          ->first();

      if (!$mla) {
          return $this->response->setJSON([
              'status' => false,
              'message' => 'MLA not found for this constituency.'
          ]);
      } 

        $data = $this->request->getJSON(true);
        if (!$data) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid JSON data.'
            ]);
        }

        $complaintModel = new ComplaintModel();
        $notificationModel = new NotificationModel();


        $complaintId = $complaintModel->generateComplaintId();


        $complaintData = [
            'complaint_id' => $complaintId,
            'created_by_type' => 'Opposition Leader',
            'created_by_id'   => $leader['id'],
            // 'user_id'      => $voter['id'],
            // 'voter_id'     => $voter['voter_id'],
            'user_id'  => null,
            'voter_id' => null,

            'title'        => $data['title'] ?? null,
            'description'  => $data['description'] ?? null,
            'location'     => $data['location'] ?? null,
            'village'      => $data['village'] ?? null,
            'priority'     => $data['priority'] ?? 'Medium',
            'district'     => $leader['district_id'],
            'constituency' => $leader['constituency_id'],
            'mla'          => $mla['id'],
            'latitude'  => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,

            'status'       => 'Pending',
            'created_at'   => date('Y-m-d H:i:s')
        ];


        $complaintModel->insert($complaintData);
        $complaintDbId = $complaintModel->getInsertID();

        $notificationModel->sendNotification([
            'user_type'         => 'mla',
            'user_id'           => $complaintData['mla'],
            'title'             => 'New Complaint Received',
            'message'           => $complaintData['title'],
            'notification_type' => 'complaint',
            'reference_type'    => 'complaint',
            'reference_id'      => $complaintDbId,
        ]);

    

        if (!empty($mla['fcm_token'])) {
    try {

        $firebase = new \App\Libraries\FirebaseNotification();

        $result = $firebase->sendNotification(
    $mla['fcm_token'],
    'New Complaint Received',
    $complaintData['title'],
    [
        'type' => 'complaint',
        'complaint_id' => (string) $complaintDbId
    ]
);

log_message('info', 'Firebase Notification Sent: ' . json_encode($result));

    } catch (\Throwable $e) {
        log_message('error', 'Firebase Error: ' . $e->getMessage());
    }
}

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Complaint submitted successfully',
            'complaint_id' => $complaintId
        ]);
        
    }

    public function complaintList()
{
    $leader = $this->request->oppositionLeader;

    if (!$leader) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Unauthorized.'
        ]);
    }


    $complaintModel = new ComplaintModel();
    $page = $this->request->getGet('page') ?? 1;

    $limit = $this->request->getGet('limit') ?? 20;

    $status = $this->request->getGet('status');

    $offset = ($page - 1) * $limit;

$status = strtolower(trim($status ?? ''));
$search = trim($this->request->getGet('search') ?? '');

$statusMap = [
    'pending'     => 'Pending',
    // 'in_progress' => 'In Progress',
    'resolved'    => 'Resolved'
];

if (!empty($status) && isset($statusMap[$status])) {
    $status = $statusMap[$status];
}

$complaints = $complaintModel->getComplaintListByLeader(
    $leader['id'],
    $limit,
    $offset,
    $status,
    $search
);

foreach ($complaints as &$complaint) {

    $complaint['attachment'] = !empty($complaint['attachment'])
        ? json_decode($complaint['attachment'], true)
        : [];
}

    return $this->response->setJSON([
    'status' => true,
    'leader_id' => $leader['id'],
    'page' => $page,
    'limit' => $limit,
    'status_filter' => $status ?: 'all',
    'data' => $complaints,
    'search' => $search,
]);
}

public function uploadComplaintImage($part1, $part2, $part3)
{
    $complaintId = $part1 . '/' . $part2 . '/' . $part3;
    $leader = $this->request->oppositionLeader;

    if (!$leader) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Unauthorized.'
        ]);
    }

    $complaintModel = new ComplaintModel();

    $complaint = $complaintModel
    ->where('complaint_id', $complaintId)
    ->where('created_by_type', 'Opposition Leader')
    ->where('created_by_id', $leader['id'])
    ->first();

    if (!$complaint) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Complaint not found or access denied.'
        ]);
    }

    $files = $this->request->getFileMultiple('image');

    if (empty($files)) {
    return $this->response->setJSON([
        'status' => false,
        'message' => 'Please select at least one image.'
    ]);
}

    $uploadedImages = [];

foreach ($files as $file) {

    if ($file->isValid() && !$file->hasMoved()) {

        $newName = $file->getRandomName();

        $file->move(ROOTPATH . 'uploads/complaint', $newName);

        $uploadedImages[] = $newName;
    }
}

$existingImages = [];

if (!empty($complaint['attachment'])) {

    $existingImages = json_decode($complaint['attachment'], true);

    if (!is_array($existingImages)) {
        $existingImages = [];
    }
}

$allImages = array_merge($existingImages, $uploadedImages);

$complaintModel->update($complaint['id'], [
    'attachment' => json_encode($allImages)
]);

return $this->response->setJSON([
    'status' => true,
    'message' => 'Images uploaded successfully.',
    'complaint_id' => $complaintId,
    'attachment' => $allImages
]);
}

}   