<?php

namespace App\Controllers\Api\OppositionLeader;

use CodeIgniter\RESTful\ResourceController;
use App\Models\OppositionLeaderModel;

class Auth extends ResourceController
{
    protected $oppositionLeaderModel;

    public function __construct()
    {
        $this->oppositionLeaderModel = new OppositionLeaderModel();
    }

    //OPPOSITE LEADER REGISTRATION
    public function oppositionLeaderRegister()
{
    $data = $this->request->getJSON(true);

    $oppositionLeaderModel = new OppositionLeaderModel();

    // Email Check
    if ($oppositionLeaderModel->where('email', $data['email'])->first()) {
        return $this->respond([
            'status' => false,
            'message' => 'Email already registered.'
        ], 400);
    }

    // Mobile Check
    if ($oppositionLeaderModel->where('mobile', $data['mobile'])->first()) {
        return $this->respond([
            'status' => false,
            'message' => 'Mobile number already registered.'
        ], 400);
    }

    // Aadhaar Check
    if ($oppositionLeaderModel->where('aadhaar', $data['aadhaar'])->first()) {
        return $this->respond([
            'status' => false,
            'message' => 'Aadhaar already registered.'
        ], 400);
    }

    $insertData = [
        'mla_name'        => trim($data['mla_name']),
        'profile_photo'   => null,

        'education'       => trim($data['education']),
        'profession'      => trim($data['profession']),
        'dob'             => $data['dob'] ?? null,
        'first_elected'   => $data['first_elected'] ?? null,
        'current_term'    => $data['current_term'] ?? null,
        'committees'      => $data['committees'] ?? null,
        'biography'       => $data['biography'] ?? null,

        'mobile'          => trim($data['mobile']),
        'email'           => trim($data['email']),
        'password'        => password_hash($data['password'], PASSWORD_DEFAULT),
        'gender'          => $data['gender'],

        'party'           => $data['party'] ?? null,

        'state_id'        => (int)$data['state_id'],
        'district_id'     => (int)$data['district_id'],
        'constituency_id' => (int)$data['constituency_id'],

        'address'         => trim($data['address']),
        'pincode'         => trim($data['pincode']),
        'aadhaar'         => trim($data['aadhaar']),
        'joining_date'    => $data['joining_date'] ?? null,

        'mla_code'        => null,
        'status'          => 'Pending',
        'api_token'       => null,
        'token_expiry'    => null
    ];

    $oppositionLeaderModel->insert($insertData);

    return $this->respond([
        'status'  => true,
        'message' => 'Opposition Leader registration submitted successfully. Waiting for admin approval.'
    ], 200);
}

    // =====================================================
    // OPPOSITION LEADER LOGIN API
    // =====================================================

    public function login()
    {
        $data = $this->request->getJSON(true);

        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Email and password are required'
            ], 400);
        }

        // Find MLA
        $leader = $this->oppositionLeaderModel
            ->where('email', $email)
            ->first();

        if (!$leader) {
            return $this->respond([
                'status'  => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        // Check password
        if (!password_verify($password, $leader['password'])) {
            return $this->respond([
                'status'  => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        // Check approval status
        if ($leader['status'] != 'Approved') {
            return $this->respond([
                'status'  => false,
                'message' => 'Your registration is pending admin approval.'
            ], 403);
        }

        // Generate API token only if not available
        if (empty($leader['api_token'])) {

            $token = bin2hex(random_bytes(32));

            $this->oppositionLeaderModel->update($leader['id'], [
                'api_token' => $token
            ]);

            $leader['api_token'] = $token;
        }

        // Generate token
        // $token = bin2hex(random_bytes(32));

        // $hashedToken = hash('sha256', $token);

        // $tokenExpiry = date(
        //     'Y-m-d H:i:s',
        //     strtotime('+7 days')
        // );

        // Update token
        // $updated = $this->mlaModel->update(
        //     $mla['id'],
        //     [
        //         'api_token'    => $hashedToken,
        //         'token_expiry' => $tokenExpiry
        //     ]
        // );

        // if (!$updated) {
        //     return $this->respond([
        //         'status'  => false,
        //         'message' => 'Failed to generate login token'
        //     ], 500);
        // }

        // Fetch complete MLA data with location names
        $leader = $this->oppositionLeaderModel
            ->select('
                opposition_leaders.*,
                states.state_name,
                districts.district_name,
                constituencies.constituency_name
            ')
            ->join(
                'states',
                'states.id = opposition_leaders.state_id',
                'left'
            )
            ->join(
                'districts',
                'districts.id = opposition_leaders.district_id',
                'left'
            )
            ->join(
                'constituencies',
                'constituencies.id = opposition_leaders.constituency_id',
                'left'
            )
            ->where('opposition_leaders.id', $leader['id'])
            ->first();

        // Remove sensitive data
        unset($leader['password']);
        // unset($mla['api_token']);
        // unset($mla['token_expiry']);

        return $this->respond([
            'status'     => true,
            'message'    => 'Opposition Leader login successful',
            'token'      => $leader['api_token'],
            'token_type' => 'Bearer',
            //'expires_in' => '7 days',
            'data'       => $leader
        ], 200);
    }

    public function updateProfile()
    {
         $leader = $this->request->oppositionLeader;

        if (!$leader) {
            return $this->respond([
                'status'  => false,
                'message' => 'Unauthorized'
            ], 401);
        }
          $data = $this->request->getJSON(true);
        $updateData = [

            'mla_name'      => trim($data['mla_name'] ?? ''),
            'education'     => trim($data['education'] ?? ''),
            'profession'    => trim($data['profession'] ?? ''),
            'dob'           => trim($data['dob'] ?? ''),
            'first_elected' => trim($data['first_elected'] ?? ''),
            'current_term'  => trim($data['current_term'] ?? ''),
            'committees'    => trim($data['committees'] ?? ''),
            'biography'     => trim($data['biography'] ?? ''),
            'email'         => trim($data['email'] ?? ''),
            'mobile'        => trim($data['mobile'] ?? ''),
            'gender'        => trim($data['gender'] ?? ''),
            'address'       => trim($data['address'] ?? ''),
            'pincode'       => trim($data['pincode'])

        ];

        $leaderModel = new \App\Models\OppositionLeaderModel();

        $updated = $leaderModel->update(
            $leader['id'],
            $updateData
        );

        if (!$updated) {
            return $this->respond([
                'status'  => false,
                'message' => 'Failed to update profile'
            ], 500);
        }

        $updatedProfile = $leaderModel->find($leader['id']);

        unset($updatedProfile['password']);
        unset($updatedProfile['api_token']);
        unset($updatedProfile['token_expiry']);

        return $this->respond([
            'status'  => true,
            'message' => 'Profile updated successfully',
            'data'    => $updatedProfile
        ], 200);
    }


    public function leaderProfilePhoto()
{
    $leader = $this->request->oppositionLeader;

    if (!$leader) {
        return $this->respond([
            'status'  => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $photo = $this->request->getFile('profile_photo');

    if (!$photo) {
        return $this->respond([
            'status'  => false,
            'message' => 'Profile photo is required'
        ], 400);
    }

    if (!$photo->isValid()) {
        return $this->respond([
            'status'  => false,
            'message' => $photo->getErrorString()
        ], 400);
    }

    if ($photo->hasMoved()) {
        return $this->respond([
            'status'  => false,
            'message' => 'Photo already uploaded'
        ], 400);
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $extension = strtolower($photo->getExtension());

    if (!in_array($extension, $allowed, true)) {
        return $this->respond([
            'status'  => false,
            'message' => 'Only JPG, JPEG, PNG and WEBP images allowed'
        ], 400);
    }

    // Store outside public folder
    $uploadPath = ROOTPATH . 'uploads/opposition_leader/';

    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    // =========================
    // Delete Old Photo
    // =========================
    if (!empty($leader['profile_photo'])) {

        $oldPhoto = $uploadPath . $leader['profile_photo'];

        if (file_exists($oldPhoto)) {
            unlink($oldPhoto);
        }
    }

    // =========================
    // Upload New Photo
    // =========================
    $photoName = $photo->getRandomName();

    $photo->move($uploadPath, $photoName);

    // =========================
    // Update Database
    // =========================
    $leaderModel = new \App\Models\OppositionLeaderModel();

    $updated = $leaderModel->update(
        $leader['id'],
        [
            'profile_photo' => $photoName
        ]
    );

    if (!$updated) {

        // Delete newly uploaded photo
        if (file_exists($uploadPath . $photoName)) {
            unlink($uploadPath . $photoName);
        }

        return $this->respond([
            'status'  => false,
            'message' => 'Failed to update profile photo'
        ], 500);
    }

    return $this->respond([
        'status'  => true,
        'message' => 'Profile photo uploaded successfully',
        'data'    => [
            'profile_photo' => $photoName
        ]
    ], 200);
}

public function changePassword()
{
    // Get authenticated MLA from auth filter
    $leader = $this->request->oppositionLeader;

    if (!$leader || empty($leader['id'])) {
        return $this->respond([
            'status'  => false,
            'message' => 'Unauthorized. Please login again.'
        ], 401);
    }

    // Get JSON request body
    $data = $this->request->getJSON(true);

    if (!$data) {
        return $this->respond([
            'status'  => false,
            'message' => 'Invalid JSON data.'
        ], 400);
    }

    $currentPassword = $data['current_password'] ?? '';
    $newPassword     = $data['new_password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';

    // =========================
    // VALIDATION
    // =========================

    if (
        $currentPassword === '' ||
        $newPassword === '' ||
        $confirmPassword === ''
    ) {
        return $this->respond([
            'status'  => false,
            'message' => 'All password fields are required.'
        ], 400);
    }

    if (strlen($newPassword) < 8) {
        return $this->respond([
            'status'  => false,
            'message' => 'New password must be at least 8 characters.'
        ], 400);
    }

    if ($newPassword === $currentPassword) {
        return $this->respond([
            'status'  => false,
            'message' => 'New password must be different from current password.'
        ], 400);
    }

    if ($newPassword !== $confirmPassword) {
        return $this->respond([
            'status'  => false,
            'message' => 'New password and confirm password do not match.'
        ], 400);
    }

    // =========================
    // VERIFY CURRENT PASSWORD
    // =========================

    if (!password_verify($currentPassword, $leader['password'])) {
        return $this->respond([
            'status'  => false,
            'message' => 'Current password is incorrect.'
        ], 400);
    }

    // =========================
    // HASH NEW PASSWORD
    // =========================

    $hashedPassword = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    // =========================
    // UPDATE PASSWORD
    // =========================

    $updated = $this->oppositionLeaderModel->update(
        $leader['id'],
        [
            'password' => $hashedPassword
        ]
    );

    if (!$updated) {
        return $this->respond([
            'status'  => false,
            'message' => 'Failed to change password. Please try again.'
        ], 500);
    }

    return $this->respond([
        'status'  => true,
        'message' => 'Password changed successfully.'
    ], 200);
}

public function updateFcmToken()
{
    $leader = $this->request->oppositionLeader;

    if (!$leader) {
        return $this->respond([
            'status' => false,
            'message' => 'Unauthorized.'
        ], 401);
    }

    $data = $this->request->getJSON(true);

    if (empty($data['fcm_token'])) {
        return $this->respond([
            'status' => false,
            'message' => 'FCM token is required.'
        ], 400);
    }

    $this->oppositionLeaderModel->update($leader['id'], [
        'fcm_token' => trim($data['fcm_token'])
    ]);

    return $this->respond([
        'status' => true,
        'message' => 'FCM token updated successfully.'
    ]);
}



}