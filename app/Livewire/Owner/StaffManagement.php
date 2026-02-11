<?php

namespace App\Livewire\Owner;

use App\Models\Staff;
use App\Models\StaffCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;


class StaffManagement extends Component
{
    public $name;
    public $email;
    public $phone_number;
    public $role;
    public $assigned_table;
    public $status = 'active';

    public $totalStaff;
    public $activeStaff;
    public $inactiveStaff;
    public $staffList;
    public $staffcategories = [];

    public $editingStaffId = null;
    public $isEditing = false;

    public function mount()
    {
        abort_unless(Auth::check() && Auth::user()->bar, 403);

        $bar = Auth::user()->bar;

        $this->staffcategories = $bar ? $bar->staffcategories()->pluck('name')->toArray() : [];
        $this->loadSummary();
    }

    public function loadSummary()
    {
        $barId = Auth::user()->bar->id;

        $this->totalStaff = Staff::where('bar_id', $barId)->count();
        $this->activeStaff = Staff::where('bar_id', $barId)->where('status', 'active')->count();
        $this->inactiveStaff = Staff::where('bar_id', $barId)->where('status', 'inactive')->count();

        $this->staffList = Staff::where('bar_id', $barId)->latest()->get();
    }

    public function addStaff()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:staff,email,NULL,id,bar_id,' . Auth::user()->bar->id,
            'phone_number' => 'required|string|unique:staff,phone_number,NULL,id,bar_id,' . Auth::user()->bar->id,
            'role' => 'required|string',
        ]);

        $bar = Auth::user()->bar;
        $barId = $bar->id;

        $staff = Staff::create([
            'bar_id' => $barId,
            'name' => $this->name,
            'loginid' => Str::upper(Str::random(8)),
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'role' => $this->role,
            'password' => Hash::make($this->phone_number),
            // 'assigned_table' => $this->assigned_table,
            'status' => 'active',
        ]);

        $link = $staff->staff_link;

        // ✅ Generate QR code
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_H,
            'scale' => 5,
            'imageBase64' => false,
        ]);

        $qrCode = (new QRCode($options))->render($link);

        $qrPath = null;
        if ($qrCode) {
            $safeBarFolder = 'bar_' . $bar->id;
            $fileName = uniqid('staff_') . '.png';
        
            $path = "qr-codes/{$safeBarFolder}/{$fileName}";
        
            Storage::disk('public')->put($path, $qrCode);
        
            $qrPath = "storage/{$path}";
        }

        $staff->update([
            'link' => $link, 
            'qr_code' => $qrPath,
        ]);

        StaffCategory::firstOrCreate([
            'bar_id' => $barId,
            'name' => $this->role,
        ]);

        $this->reset(['name', 'email', 'phone_number', 'role']);
        $this->loadSummary();

        $this->dispatch('staff-added', [
            'message' => 'Staff added successfully with QR code.'
        ]);
    }

    public function toggleStatus($id)
    {
        $staff = Staff::where('id', $id)
            ->where('bar_id', auth()->user()->bar->id)
            ->firstOrFail();

        if ($staff) {
            $staff->status = $staff->status === 'active' ? 'inactive' : 'active';
            $staff->save();
            $this->loadSummary();

            // ✅ Dispatch SweetAlert
            $statusMessage = $staff->status === 'active'
                ? 'Staff activated successfully!'
                : 'Staff deactivated successfully!';

            $this->dispatch('status-changed', message: $statusMessage, status: $staff->status);
        }
    }

    public function editStaff($id)
    {
        $staff = Staff::where('id', $id)
            ->where('bar_id', auth()->user()->bar->id)
            ->firstOrFail();

        $this->editingStaffId = $staff->id;
        $this->isEditing = true;

        $this->name = $staff->name;
        $this->email = $staff->email;
        $this->phone_number = $staff->phone_number;
        $this->role = $staff->role;
        $this->assigned_table = $staff->assigned_table;

        $this->dispatch('open-staff-modal');
    }


    public function updateStaff()
    {
        abort_unless($this->editingStaffId, 403);

        $barId = auth()->user()->bar->id;

        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:staff,email,' . $this->editingStaffId . ',id,bar_id,' . $barId,
            'phone_number' => 'required|string|unique:staff,phone_number,' . $this->editingStaffId . ',id,bar_id,' . $barId,
            'role' => 'required|string',
        ]);

        $staff = Staff::where('id', $this->editingStaffId)
            ->where('bar_id', $barId)
            ->firstOrFail();

        $staff->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'role' => $this->role,
        ]);

        $this->resetForm();

        $this->loadSummary();

        $this->dispatch('staff-updated', message: 'Staff updated successfully');
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'email',
            'phone_number',
            'role',
            'editingStaffId',
            'isEditing'
        ]);
    }


    #[On('delete-staff')]
    public function deleteStaff($id)
    {
        $staff = Staff::where('id', $id)
            ->where('bar_id', auth()->user()->bar->id) 
            ->firstOrFail();

        if ($staff->qr_code && Storage::disk('public')->exists(str_replace('storage/', '', $staff->qr_code))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $staff->qr_code));
        }

        $staff->delete();

        $this->loadSummary();

        $this->dispatch('staff-deleted', message: 'Staff deleted successfully');
    }

    public function render()
    {
        return view('livewire.owner.staff-management', [
            'staffcategories' => $this->staffcategories,])
            ->layout('components.layouts.ownerapp', [
                'title' => 'Staff Management'
            ]);
    }
}
