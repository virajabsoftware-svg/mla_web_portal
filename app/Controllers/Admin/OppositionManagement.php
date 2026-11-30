<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OppositionLeaderModel;
use App\Models\StateModel;
use App\Models\DistrictModel;
use App\Models\ConstituencyModel;
use App\Models\PartyModel;

class OppositionManagement extends BaseController
{
    protected $oppositionModel;
    protected $stateModel;
    protected $districtModel;
    protected $constituencyModel;
    protected $partyModel;

    public function __construct()
    {
        $this->oppositionModel = new OppositionLeaderModel();
        $this->stateModel = new StateModel();
        $this->districtModel = new DistrictModel();
        $this->constituencyModel = new ConstituencyModel();
        $this->partyModel = new PartyModel();
    }

    // ==========================================
    // OPPOSITION MANAGEMENT PAGE
    // ==========================================

    public function index()
    {
        $data['states'] = $this->stateModel
            ->orderBy('state_name', 'ASC')
            ->findAll();

        $data['districts'] = $this->districtModel
            ->orderBy('district_name', 'ASC')
            ->findAll();

        $data['constituencies'] = $this->constituencyModel
            ->orderBy('constituency_name', 'ASC')
            ->findAll();

        $data['parties'] = $this->partyModel
            ->where('status', 'Active')
            ->orderBy('party_name', 'ASC')
            ->findAll();

        $data['oppositionLeaders'] = $this->oppositionModel
            ->select('
                opposition_leaders.*,
                states.state_name,
                districts.district_name,
                constituencies.constituency_name,
                parties.party_name,
                parties.party_logo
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
            ->join(
                'parties',
                'parties.id = opposition_leaders.party',
                'left'
            )
            ->orderBy('opposition_leaders.id', 'DESC')
            ->findAll();

        return view('admin/opposition_management', $data);
    }

    // ==========================================
    // ADD OPPOSITION MLA
    // ==========================================

    public function save()
    {
        $partyId = (int) $this->request->getPost('party');

        if ($partyId <= 0 || !$this->partyModel->find($partyId)) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with('error', 'Please select a valid party.');
        }

        $photo = $this->request->getFile('profile_photo');
        $photoName = '';

        if ($photo && $photo->isValid() && !$photo->hasMoved()) {

            $uploadPath = FCPATH . 'uploads/opposition/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $photoName = $photo->getRandomName();
            $photo->move($uploadPath, $photoName);
        }

        $lastLeader = $this->oppositionModel
            ->where('mla_code IS NOT NULL')
            ->orderBy('id', 'DESC')
            ->first();

        $mlaCode = (
            $lastLeader && !empty($lastLeader['mla_code'])
        )
            ? (int) $lastLeader['mla_code'] + 1
            : 1001;

        $data = [
            'mla_code'        => $mlaCode,
            'mla_name'        => trim($this->request->getPost('mla_name')),
            'profile_photo'   => $photoName,

            'education'       => trim($this->request->getPost('education')),
            'profession'      => trim($this->request->getPost('profession')),
            'dob'             => $this->request->getPost('dob') ?: null,
            'first_elected'   => $this->request->getPost('first_elected') ?: null,
            'current_term'    => trim($this->request->getPost('current_term')),
            'committees'      => trim($this->request->getPost('committees')),
            'biography'       => trim($this->request->getPost('biography')),

            'mobile'          => trim($this->request->getPost('mobile')),
            'email'           => trim($this->request->getPost('email')),
            'password'        => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'gender'          => $this->request->getPost('gender'),

            'party'           => $partyId,

            'state_id'        => (int) $this->request->getPost('state_id'),
            'district_id'     => (int) $this->request->getPost('district_id'),
            'constituency_id' => (int) $this->request->getPost('constituency_id'),

            'address'         => trim($this->request->getPost('address')),
            'pincode'         => trim($this->request->getPost('pincode')),
            'aadhaar'         => trim($this->request->getPost('aadhaar')),
            'joining_date'    => $this->request->getPost('joining_date') ?: null,

            'status'          => $this->request->getPost('status') ?: 'Pending'
        ];

        if (!$this->oppositionModel->insert($data)) {

            if (!empty($photoName)) {
                $photoPath = FCPATH . 'uploads/opposition/' . $photoName;

                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }

            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with(
                    'error',
                    implode('<br>', $this->oppositionModel->errors())
                );
        }

        return redirect()
            ->to(base_url('admin/opposition-management'))
            ->with('success', 'Opposition MLA added successfully.');
    }

    // ==========================================
    // GET OPPOSITION MLA DETAILS - AJAX
    // ==========================================

    public function get($id)
    {
        $leader = $this->oppositionModel
            ->select('
                opposition_leaders.*,
                states.state_name,
                districts.district_name,
                constituencies.constituency_name,
                parties.party_name,
                parties.party_logo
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
            ->join(
                'parties',
                'parties.id = opposition_leaders.party',
                'left'
            )
            ->where('opposition_leaders.id', $id)
            ->first();

        if ($leader) {
            // Never return the password hash to the browser.
            unset($leader['password']);

            return $this->response->setJSON([
                'status' => true,
                'data'   => $leader
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Opposition MLA not found.'
        ]);
    }

    // ==========================================
    // UPDATE OPPOSITION MLA
    // ==========================================

    public function update()
    {
        $id = (int) $this->request->getPost('id');

        if ($id <= 0) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with('error', 'Invalid Opposition MLA ID.');
        }

        $leader = $this->oppositionModel->find($id);

        if (!$leader) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with('error', 'Opposition MLA not found.');
        }

        $partyId = (int) $this->request->getPost('party');

        if ($partyId <= 0 || !$this->partyModel->find($partyId)) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with('error', 'Please select a valid party.');
        }

        $data = [
            'mla_name'        => trim($this->request->getPost('mla_name')),
            'mobile'          => trim($this->request->getPost('mobile')),
            'email'           => trim($this->request->getPost('email')),
            'gender'          => $this->request->getPost('gender'),

            'education'       => trim($this->request->getPost('education')),
            'profession'      => trim($this->request->getPost('profession')),
            'dob'             => $this->request->getPost('dob') ?: null,
            'first_elected'   => $this->request->getPost('first_elected') ?: null,
            'current_term'    => trim($this->request->getPost('current_term')),
            'committees'      => trim($this->request->getPost('committees')),
            'biography'       => trim($this->request->getPost('biography')),

            'party'           => $partyId,

            'state_id'        => (int) $this->request->getPost('state_id'),
            'district_id'     => (int) $this->request->getPost('district_id'),
            'constituency_id' => (int) $this->request->getPost('constituency_id'),

            'address'         => trim($this->request->getPost('address')),
            'pincode'         => trim($this->request->getPost('pincode')),
            'aadhaar'         => trim($this->request->getPost('aadhaar')),
            'joining_date'    => $this->request->getPost('joining_date') ?: null,

            'status'          => $this->request->getPost('status') ?: 'Pending'
        ];

        // Generate code and API token on first approval.
        if (
            $leader['status'] === 'Pending' &&
            $data['status'] === 'Approved'
        ) {
            $lastLeader = $this->oppositionModel
                ->where('mla_code IS NOT NULL')
                ->orderBy('id', 'DESC')
                ->first();

            $data['mla_code'] = (
                $lastLeader && !empty($lastLeader['mla_code'])
            )
                ? (int) $lastLeader['mla_code'] + 1
                : 1001;

            $data['api_token'] = bin2hex(random_bytes(32));
        }

        // Update password only when entered.
        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $data['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        // Update profile photo.
        $photo = $this->request->getFile('profile_photo');

        if ($photo && $photo->isValid() && !$photo->hasMoved()) {

            $uploadPath = FCPATH . 'uploads/opposition/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $photo->getRandomName();
            $photo->move($uploadPath, $newName);

            if (
                !empty($leader['profile_photo']) &&
                $leader['profile_photo'] !== 'default-user.png'
            ) {
                $oldPhotoPath = $uploadPath . $leader['profile_photo'];

                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            $data['profile_photo'] = $newName;
        }

        if (!$this->oppositionModel->update($id, $data)) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with(
                    'error',
                    implode('<br>', $this->oppositionModel->errors())
                );
        }

        return redirect()
            ->to(base_url('admin/opposition-management'))
            ->with('success', 'Opposition MLA updated successfully.');
    }

    // ==========================================
    // DELETE OPPOSITION MLA
    // ==========================================

    public function delete($id)
    {
        $leader = $this->oppositionModel->find($id);

        if (!$leader) {
            return redirect()
                ->to(base_url('admin/opposition-management'))
                ->with('error', 'Opposition MLA not found.');
        }

        if (
            !empty($leader['profile_photo']) &&
            $leader['profile_photo'] !== 'default-user.png'
        ) {
            $photoPath = FCPATH . 'uploads/opposition/' . $leader['profile_photo'];

            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        $this->oppositionModel->delete($id);

        return redirect()
            ->to(base_url('admin/opposition-management'))
            ->with('success', 'Opposition MLA deleted successfully.');
    }

    // ==========================================
    // GET CONSTITUENCIES BY DISTRICT
    // ==========================================

    public function getConstituencies($districtId)
    {
        $constituencies = $this->constituencyModel
            ->where('district_id', $districtId)
            ->orderBy('constituency_name', 'ASC')
            ->findAll();

        return $this->response->setJSON($constituencies);
    }
}
