# Bug Report - Laravel Multitenant Hotel PMS

## Critical Bugs

### 1. Invoice Number Generation Still Uses Insecure uniqid()
**File:** `app/Http/Controllers/Tenant/InvoiceController.php:31`
**Severity:** CRITICAL
**Issue:** Invoice number generation uses `uniqid()` which is not cryptographically secure
```php
'invoice_number' => 'INV-' . strtoupper(uniqid()), // VULNERABLE
```
**Fix:** Use the secure method from BookingController:
```php
private function generateInvoiceNumber(): string
{
    do {
        $invoiceNumber = 'INV-' . strtoupper(Str::random(12));
    } while (Invoice::where('invoice_number', $invoiceNumber)->exists());
    return $invoiceNumber;
}
```

### 2. Missing Authorization in GuestController
**File:** `app/Http/Controllers/Tenant/GuestController.php`
**Severity:** CRITICAL
**Issue:** No authorization checks - any authenticated user can view/edit/delete any guest
```php
public function index() {
    $guests = Guest::withCount('bookings')->latest()->get(); // No authorization
    return view('tenant.guests.index', compact('guests'));
}
```
**Fix:** Add authorization checks:
```php
public function index() {
    $this->authorize('viewAny', Guest::class);
    // ...
}
```

### 3. Missing Authorization in RoomController
**File:** `app/Http/Controllers/Tenant/RoomController.php`
**Severity:** CRITICAL
**Issue:** No authorization checks - any authenticated user can manage rooms
**Fix:** Add authorization policies and checks (similar to BookingPolicy)

### 4. Missing Authorization in InvoiceController
**File:** `app/Http/Controllers/Tenant/InvoiceController.php`
**Severity:** CRITICAL
**Issue:** No authorization checks - any authenticated user can view/modify invoices and payments
**Fix:** Add authorization checks and payment validation

### 5. Missing Authorization in RoomTypeController
**File:** `app/Http/Controllers/Tenant/RoomTypeController.php`
**Severity:** CRITICAL
**Issue:** No authorization checks
**Fix:** Add authorization policies

## High Priority Bugs

### 6. Unvalidated Status Values in RoomController
**File:** `app/Http/Controllers/Tenant/RoomController.php:30, 49`
**Severity:** HIGH
**Issue:** Status validation doesn't restrict to valid enum values
```php
'status' => 'required|string', // Accepts ANY string!
```
**Fix:**
```php
'status' => 'required|in:Available,Occupied,Dirty,Maintenance',
```

### 7. Negative/Zero Prices Allowed in RoomTypeController
**File:** `app/Http/Controllers/Tenant/RoomTypeController.php:27, 45`
**Severity:** HIGH
**Issue:** No min validation on prices
```php
'base_price' => 'required|numeric', // Could be -100 or 0
'capacity' => 'required|integer', // Could be 0 or negative
```
**Fix:**
```php
'base_price' => 'required|numeric|min:0.01|max:999999.99|regex:/^\d+(\.\d{1,2})?$/',
'capacity' => 'required|integer|min:1|max:999',
```

### 8. No Pagination in Large Result Sets
**Files:** 
- `app/Http/Controllers/Tenant/GuestController.php:14`
- `app/Http/Controllers/Tenant/RoomController.php:15`
- `app/Http/Controllers/Tenant/InvoiceController.php:16`

**Severity:** HIGH
**Issue:** Using `.get()` instead of `.paginate()` will load all records into memory
```php
$guests = Guest::withCount('bookings')->latest()->get(); // Memory hog!
```
**Fix:**
```php
$guests = Guest::withCount('bookings')->latest()->paginate(15);
```

### 9. Hardcoded Tax Rate in InvoiceController
**File:** `app/Http/Controllers/Tenant/InvoiceController.php:33-34`
**Severity:** HIGH
**Issue:** Tax hardcoded to 10% instead of using config
```php
'tax_amount' => $booking->total_price * 0.1, // Hardcoded
```
**Fix:**
```php
'tax_amount' => $booking->total_price * config('billing.tax_rate', 0.1),
```

### 10. Overpayment Not Prevented in InvoiceController
**File:** `app/Http/Controllers/Tenant/InvoiceController.php:49-71`
**Severity:** HIGH
**Issue:** Users can pay more than the invoice balance
```php
$newAmountPaid = $invoice->amount_paid + $request->amount_paid; // No max validation
```
**Fix:**
```php
$request->validate([
    'amount_paid' => 'required|numeric|min:0.01|max:' . $invoice->balance_due,
]);
```

### 11. Incorrect Invoice Status String
**File:** `app/Http/Controllers/Tenant/InvoiceController.php:58`
**Severity:** HIGH
**Issue:** Uses 'Partial' instead of valid status 'Partially Paid'
```php
$status = 'Partial'; // Should be 'Partially Paid'
```
**Fix:**
```php
$status = 'Partially Paid'; // Matches Invoice model constants
```

### 12. Missing Field Validation in GuestController::store()
**File:** `app/Http/Controllers/Tenant/GuestController.php:23-49`
**Severity:** HIGH
**Issue:** Fields are assigned without validation:
- `phone` - used but not validated
- `id_card_type` - used but not validated
- `id_card_number` - used but not validated

**Fix:**
```php
$request->validate([
    'first_name' => 'required|string|max:255',
    'last_name' => 'required|string|max:255',
    'email' => 'required|email|unique:guests,email',
    'phone' => 'nullable|string|max:20',
    'id_card_type' => 'nullable|string|in:passport,national_id,drivers_license',
    'id_card_number' => 'nullable|string|unique:guests,id_card_number',
    'id_proof' => 'nullable|image|max:2048',
    'is_vip' => 'boolean',
    'preferences' => 'nullable|string|max:500'
]);
```

### 13. Inconsistent Validation in GuestController::update()
**File:** `app/Http/Controllers/Tenant/GuestController.php:65-86`
**Severity:** HIGH
**Issue:** `preferences` field is assigned but not validated in update
**Fix:** Add missing fields to validation array

## Medium Priority Bugs

### 14. No Unique Constraint Validation for Guest Phone Numbers
**File:** `app/Http/Controllers/Tenant/GuestController.php`
**Severity:** MEDIUM
**Issue:** Phone numbers can be duplicated
**Fix:** Add unique constraint in migration and validation

### 15. File Upload Without Security Checks
**File:** `app/Http/Controllers/Tenant/GuestController.php:35-37, 74-75`
**Severity:** MEDIUM
**Issue:** No validation of file mime types beyond `image|max:2048`
**Fix:**
```php
'id_proof' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
```

### 16. Lack of Transaction in Payment Processing
**File:** `app/Http/Controllers/Tenant/InvoiceController.php:49-71`
**Severity:** MEDIUM
**Issue:** Payment update not wrapped in transaction - data inconsistency if error occurs
**Fix:**
```php
DB::transaction(function () use ($invoice, $request) {
    // Update logic here
});
```

### 17. Missing Validation for Unique Room Numbers per Tenant
**File:** `app/Http/Controllers/Tenant/RoomController.php:28`
**Severity:** MEDIUM
**Issue:** Room numbers should be unique per tenant, not globally
```php
'room_number' => 'required|string|unique:rooms,room_number',
```
**Fix:** Current implementation may actually be okay since each tenant has separate database, but worth verifying

### 18. No Cascade Delete Policy for Rooms with Active Bookings
**File:** `app/Http/Controllers/Tenant/RoomController.php:57-61`
**Severity:** MEDIUM
**Issue:** No validation before deleting rooms
**Fix:** Add check like RoomTypeController:
```php
if ($room->bookings()->where('status', '!=', 'Completed')->count() > 0) {
    return redirect()->back()->with('error', 'Cannot delete room with active bookings.');
}
```

### 19. No N+1 Query Prevention in GuestController
**File:** `app/Http/Controllers/Tenant/GuestController.php:14`
**Severity:** MEDIUM
**Issue:** `withCount('bookings')` is good, but no eager loading for other relationships
**Fix:** Add other relationships that views might need:
```php
$guests = Guest::withCount('bookings')
    ->with('bookings')
    ->latest()
    ->paginate(15);
```

## Summary of Required Fixes

| Priority | Count | Issues |
|----------|-------|--------|
| CRITICAL | 5 | Invoice uniqid, Missing auth (4 controllers) |
| HIGH | 9 | Status validation, price validation, pagination, overpayment, etc. |
| MEDIUM | 5 | File security, transactions, cascade deletes, N+1 queries |

**Total Bugs Found:** 19
**Estimated Fix Time:** 2-3 hours
