<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bar;
use App\Models\Staff;
use App\Models\TableQrCode;
use App\Models\StoreVisit;
use Illuminate\Support\Str;

class StoreEntryController extends Controller
{
    public function staffEntry(Request $request, $id)
    {
        $bar = Bar::where('slug', $request->route('barSubdomain'))
            ->where('bar_status', 'active')
            ->firstOrFail();

        $staff = $bar->staff()
            ->where('unique_code', strtoupper($id))
            ->firstOrFail();

        $ip = $request->ip();

        $existingVisit = StoreVisit::where('bar_id', $bar->id)
            ->where('ip_address', $ip)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($existingVisit) {
            return redirect()->route('store.visit', [
                'barSubdomain' => $bar->slug,
                'token' => $existingVisit->visit_token,
            ]);
        }

        $visit = StoreVisit::create([
            'bar_id' => $bar->id,
            'staff_id' => $staff->id,
            'ip_address' => $ip,
            'visit_token' => (string) Str::uuid(),
            'status' => 'active',
            'expires_at' => now()->addHours(2),
        ]);

        return redirect()->route('store.visit', [
            'barSubdomain' => $bar->slug,
            'token' => $visit->visit_token,
        ]);
    }

    public function tableEntry(Request $request, $code)
    {
        $bar = Bar::where('slug', $request->route('barSubdomain'))
            ->where('bar_status', 'active')
            ->firstOrFail();
            
        $table = $bar->tables()->where('unique_code', strtoupper($request->route('code')))->firstOrFail();

        $ip = $request->ip();

        $existingVisit = StoreVisit::where('bar_id', $bar->id)
            ->where('ip_address', $ip)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($existingVisit) {
            return redirect()->route('store.visit', [
                'barSubdomain' => $bar->slug,
                'token' => $existingVisit->visit_token,
            ]);
        }

        $visit = StoreVisit::create([
            'bar_id' => $bar->id,
            'table_id' => $table->id,
            'visit_token' => Str::uuid(),
            'ip_address' => $ip,
            'status' => 'active',
            'expires_at' => now()->addHours(2),
        ]);

        return redirect()->route('store.visit', [
            'barSubdomain' => $bar->slug,
            'token' => $visit->visit_token,
        ]);
    }
}

