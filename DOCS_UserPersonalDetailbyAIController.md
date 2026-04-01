# UserPersonalDetailbyAIController Documentation

## Overview

`UserPersonalDetailbyAIController` is a Laravel controller that manages user personal details with support for AJAX pagination, search functionality, and JSON responses. It provides endpoints for creating, retrieving, and searching user records with batch data handling.

---

## Methods

### 1. `store(Request $request)`

**Description:** Creates a new user personal detail record with validated data.

**Parameters:**
- `$request` (Request): HTTP request containing form data

**Expected Request Data:**
```php
[
    'customer_name' => ['array of customer names'],
    'emp_id' => ['array of employee IDs (5 digits)'],
    'customer_mobile' => ['array of phone numbers (10 digits)'],
    'customer_email' => ['array of email addresses'],
    'address' => ['array of addresses'],
    'status' => ['array of status values (optional)']
]
```

**Validation Rules:**
- `customer_name.*` - Required
- `emp_id.*` - Required, integer, exactly 5 digits
- `customer_mobile.*` - Required, integer, exactly 10 digits
- `customer_email.*` - Required, valid email format
- `address.*` - Required
- `status.*` - Required

**Returns:**
- `RedirectResponse` - Redirects to 'add' route on success
- `RedirectResponse` - Redirects back with error messages if validation fails
- `string` - Error message if exception occurs

**Example Usage:**
```php
POST /store
Content-Type: application/x-www-form-urlencoded

customer_name[0]=John%20Doe&emp_id[0]=12345&customer_mobile[0]=9876543210&customer_email[0]=john@example.com&address[0]=123%20Street&status[0]=1
```

**Side Effects:**
- Creates database record in `user_personal_details` table
- Sets flash session message: "User details created successfully!"

---

### 2. `list(Request $request)`

**Description:** Retrieves paginated list of all user personal details (2 per page).

**Parameters:**
- `$request` (Request): HTTP request object

**Returns:**
- `View` - Returns 'user_personal_details_list' view with paginated data
- `string` - Error message if exception occurs

**View Data:**
```php
[
    'item' => LengthAwarePaginator // Paginated collection
]
```

**Pagination:**
- Per page: 2 records
- Uses simple pagination

**Example Usage:**
```php
GET /list
```

---

### 3. `ailist(Request $request)`

**Description:** AI-enabled list endpoint - retrieves paginated list of user details (identical to `list` method).

**Parameters:**
- `$request` (Request): HTTP request object

**Returns:**
- `View` - Returns 'user_personal_details_list' view with paginated data
- `string` - Error message if exception occurs

**Example Usage:**
```php
GET /ailist
```

---

### 4. `Ajaxlist(Request $request)`

**Description:** AJAX endpoint for searching and retrieving user details with HTML table and pagination links.

**Parameters:**
- `$request` (Request): HTTP request containing optional search parameter

**Request Data:**
```php
[
    'search' => 'search_keyword' // Optional search term
]
```

**Search Behavior:**
- Searches across the JSON `data` column using LIKE operator
- Partial matches supported
- Case-insensitive search

**Returns:**
- `array` - Array with 'table' and 'pagination' keys
  ```php
  [
      'table' => '<tr>...</tr>...',  // HTML table rows
      'pagination' => '<div>...</div>' // Pagination HTML
  ]
  ```
- `string` - Error message if exception occurs

**Table Format:**
```html
<tr>
  <td>id</td>
  <td>created_at</td>
  <td>
    <table>
      <tr>
        <th>Customer ID</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Phone number</th>
        <th>Address</th>
        <th>Status</th>
      </tr>
      <tr>
        <td>emp_id</td>
        <td>name</td>
        <td>email</td>
        <td>mobile</td>
        <td>address</td>
        <td>Active/In-Active</td>
      </tr>
    </table>
  </td>
</tr>
```

**Example Usage:**
```php
POST /ajax/list
Content-Type: application/json

{
    "search": "John"
}
```

---

### 5. `ajaxPagination(Request $request)`

**Description:** Handles AJAX pagination with optional search filtering.

**Parameters:**
- `$request` (Request): HTTP request containing optional search parameter

**Request Data:**
```php
[
    'search' => 'search_keyword' // Optional search term
]
```

**Returns:**
- AJAX Request: `View` - Returns 'presult' view with filtered data
- Regular Request: `View` - Returns 'ajaxPagination' view with data

**View Data:**
```php
[
    'data' => LengthAwarePaginator // Paginated collection
]
```

**Pagination:**
- Per page: 2 records

**Example Usage (AJAX):**
```php
GET /ajax-pagination?search=John
X-Requested-With: XMLHttpRequest
```

**Example Usage (Regular):**
```php
GET /ajax-pagination?search=John
```

---

### 6. `sentResponse($code, $data, $message = null)`

**Description:** Formats and returns a standardized JSON response with appropriate HTTP status code.

**Parameters:**
- `$code` (int): Response code (201, 202, 204, 422, 403, etc.)
- `$data` (mixed): Response payload data
- `$message` (string|null): Optional response message

**Code Mapping:**
| Code | HTTP Status | Purpose |
|------|------------|---------|
| 201, 202 | 200 | Success/Created |
| 204 | 200 | No Content |
| 422 | 422 | Validation Error |
| 403 | 403 | Forbidden |
| Other | As-is | Use provided code |

**Returns:**
- `JsonResponse` - Standard JSON response

**Response Format:**
```json
{
    "code": "201",
    "message": "Success message",
    "data": {
        "key": "value"
    }
}
```

**Example Usage:**
```php
return $controller->sentResponse(201, ['user_id' => 1], 'User created successfully');
```

---

## Data Structure

### UserPersonalDetail Model

The controller works with the `UserPersonalDetail` model which stores data in a JSON column.

**Database Table:** `user_personal_details`

**Structure:**
```php
[
    'id' => 1,
    'customer_name' => ['John Doe', 'Jane Doe'],
    'emp_id' => ['12345', '67890'],
    'customer_email' => ['john@example.com', 'jane@example.com'],
    'customer_mobile' => ['0123456789', '9876543210'],
    'address' => ['123 Main St', '456 Oak Ave'],
    'status' => [1, 0],  // 1 = Active, 0 = In-Active
    'created_at' => '2026-04-01 10:30:00',
    'updated_at' => '2026-04-01 10:30:00'
]
```

---

## Error Handling

All methods include try-catch blocks that catch:
- `Exception` - General exceptions
- `Throwable` - Critical errors
- `QueryException` - Database errors

**Error Response:**
- Returns error message as string
- No structured error response format

**Recommended Improvement:**
Consider returning standardized error responses via `sentResponse()`:
```php
catch (Exception $e) {
    return $this->sentResponse(500, [], $e->getMessage());
}
```

---

## Routes

Suggested route configuration:

```php
Route::post('/store', [UserPersonalDetailbyAIController::class, 'store'])->name('store');
Route::get('/list', [UserPersonalDetailbyAIController::class, 'list'])->name('list');
Route::get('/ailist', [UserPersonalDetailbyAIController::class, 'ailist'])->name('ailist');
Route::post('/ajax/list', [UserPersonalDetailbyAIController::class, 'Ajaxlist'])->name('ajax.list');
Route::get('/ajax-pagination', [UserPersonalDetailbyAIController::class, 'ajaxPagination'])->name('ajax.pagination');
```

---

## Usage Examples

### Create New User Details
```bash
curl -X POST http://localhost/store \
  -d "customer_name[0]=John Doe" \
  -d "emp_id[0]=12345" \
  -d "customer_mobile[0]=9876543210" \
  -d "customer_email[0]=john@example.com" \
  -d "address[0]=123 Main Street" \
  -d "status[0]=1"
```

### Get Paginated List
```bash
curl -X GET http://localhost/list
```

### Search via AJAX
```bash
curl -X POST http://localhost/ajax/list \
  -H "Content-Type: application/json" \
  -d '{"search":"John"}'
```

### Get JSON Response
```php
$controller->sentResponse(201, ['id' => 1], 'Record created');
// Returns HTTP 200 with JSON body
```

---

## Testing

Unit tests are available in: `tests/Feature/UserPersonalDetailbyAIControllerTest.php`

**Run Tests:**
```bash
php artisan test --filter=UserPersonalDetailbyAIControllerTest
```

**Test Cases:**
- `test_store_creates_record_and_redirects()` - Validates store functionality
- `test_list_returns_view_with_items()` - Validates list view
- `test_ajax_pagination_returns_ajax_view()` - Validates AJAX pagination
- `test_ajaxlist_includes_table_and_pagination_structure()` - Validates search and table structure
- `test_sent_response_formats_json_with_http_code()` - Validates JSON response formatting

---

## Notes

- All methods return error messages as strings on exception (consider standardizing)
- Search functionality uses LIKE operator on serialized JSON data
- Status values: 1 = Active, 0 = In-Active
- Pagination is set to 2 records per page (may need adjustment for production)
- HTML table generation is string-based (consider using templates)
