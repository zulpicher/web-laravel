<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDeviceRequest;
use App\Models\Device;
use App\Services\WhatsAppEngineService;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function __construct(protected WhatsAppEngineService $engine)
    {
    }

    public function index()
    {
        $devices = auth()->user()->devices;

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(StoreDeviceRequest $request)
    {
        auth()->user()->devices()->create([
            'name' => $request->validated('name'),
        ]);

        return redirect()->route('devices.index')->with('success', 'Device berhasil ditambahkan');
    }

    public function edit(Device $device)
    {
        $this->authorizeOwnership($device);

        return view('devices.edit', compact('device'));
    }

    public function update(StoreDeviceRequest $request, Device $device)
    {
        $this->authorizeOwnership($device);

        $device->update(['name' => $request->validated('name')]);

        return redirect()->route('devices.index')->with('success', 'Device berhasil diupdate');
    }

    public function destroy(Device $device)
    {
        $this->authorizeOwnership($device);

        $this->engine->logout($device->id);
        $device->delete();

        return redirect()->route('devices.index')->with('success', 'Device berhasil dihapus');
    }

    // === Aksi khusus koneksi WhatsApp ===

    public function connect(Device $device)
    {
        $this->authorizeOwnership($device);

        $this->engine->connect($device->id);

        return redirect()->route('devices.index')->with('info', 'Memulai koneksi, silakan scan QR');
    }

    public function qr(Device $device)
    {
        $this->authorizeOwnership($device);

        return response()->json($this->engine->getQr($device->id));
    }

    public function status(Device $device)
    {
        $this->authorizeOwnership($device);

        return response()->json($this->engine->getStatus($device->id));
    }

    private function authorizeOwnership(Device $device): void
    {
        abort_if($device->user_id !== auth()->id(), 403);
    }
}
