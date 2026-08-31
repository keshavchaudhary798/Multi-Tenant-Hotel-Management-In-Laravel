<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('domains')->get();
        return view('central.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('central.tenants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|string|unique:tenants,id',
            'hotel_name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
            'domain' => 'required|string',
        ]);

        $tenant = Tenant::create([
            'id' => $request->id,
            'hotel_name' => $request->hotel_name,
            'email' => $request->email,
        ]);

        $tenant->domains()->create([
            'domain' => $request->domain . '.localhost',
        ]);

        // Provision the default admin user for the tenant
        tenancy()->initialize($tenant);
        
        // Do NOT use Hash::make() here — the User model's 'hashed' cast
        // already hashes the password automatically on save. Double-hashing
        // would make the admin's first login fail.
        \App\Models\User::create([
            'name'     => 'Hotel Admin',
            'email'    => $request->email,
            'password' => $request->password,
            'role'     => 'Admin',
        ]);

        tenancy()->end();

        return redirect()->route('central.tenants.index')->with('success', 'Hotel created successfully! You can now log in at the subdomain with ' . $request->email);
    }

    public function edit(Tenant $tenant)

    {
        $tenant->load('domains');
        return view('central.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'hotel_name' => 'required|string',
            'email' => 'required|email',
            'domain' => 'required|string',
        ]);

        $tenant->update([
            'hotel_name' => $request->hotel_name,
            'email' => $request->email,
        ]);

        // Update or create the domain
        $domain = $tenant->domains()->first();
        if ($domain) {
            $domain->update([
                'domain' => $request->domain . '.localhost',
            ]);
        } else {
            $tenant->domains()->create([
                'domain' => $request->domain . '.localhost',
            ]);
        }

        return redirect()->route('central.tenants.index')->with('success', 'Hotel updated successfully!');
    }

    public function show(Tenant $tenant)
    {
        return redirect()->route('central.tenants.edit', $tenant);
    }

    public function impersonate(Tenant $tenant)
    {
        // Initialize tenancy to access the tenant's database
        tenancy()->initialize($tenant);
        
        // Find the first admin user in this tenant
        $user = \App\Models\User::where('role', 'Admin')->orWhere('role', 'admin')->first();
        
        if (!$user) {
            tenancy()->end();
            return redirect()->back()->with('error', 'No admin user found for this hotel.');
        }

        // Generate the impersonation token
        $token = tenancy()->impersonate($tenant, $user->id, route('tenant.dashboard'), 'web');
        
        tenancy()->end();

        // Redirect to the tenant domain with the token
        return redirect('http://' . $tenant->domains()->first()->domain . ':8000/impersonate/' . $token->token);
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('central.tenants.index')->with('success', 'Hotel deleted successfully!');
    }
}
