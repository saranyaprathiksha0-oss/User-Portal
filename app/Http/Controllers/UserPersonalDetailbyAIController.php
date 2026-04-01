<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use App\Models\UserPersonalDetail;
use Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Database\QueryException;

class UserPersonalDetailbyAIController extends Controller
{
    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(),[
                'customer_name.*' => 'required',
                'emp_id.*' => 'required|integer|digits:5',
                'customer_mobile.*' => 'required|integer|digits:10',
                'customer_email.*' => 'required|regex:/(.+)@(.+)\.(.+)/i',
                'address.*' => 'required',
                'status.*' => 'required',
            ]);

            if($validator->fails()){
                return Redirect::back()->withErrors($validator);
            }

            $status = [];
            $number = count($request->customer_name);
            $status = array_pad($status, $number, 1);

            $input = [
                'data' => [
                    'customer_name' => $request->customer_name,
                    'emp_id' => $request->emp_id,
                    'customer_email' => $request->customer_email,
                    'address' => $request->address,
                    'status' => isset($request->status) ? $request->status : $status,
                    'customer_mobile' => $request->customer_mobile,
                ]
            ];

            $item = UserPersonalDetail::create($input);
            Session::put('flash_message', 'User details created successfully!');
            return Redirect::to('add');

        } catch (Exception | Throwable | QueryException $e) {
            return $e->getMessage();
        }
    }

    public function list(Request $request) {
        try {
            $item = UserPersonalDetail::simplePaginate(2);
            return view('user_personal_details_list', ['item' => $item]);

        } catch (Exception | Throwable | QueryException $e) {
            return $e->getMessage();
        }
    }

    public function ailist(Request $request) {
        try {
            $item = UserPersonalDetail::simplePaginate(2);
            return view('user_personal_details_list', ['item' => $item]);

        } catch (Exception | Throwable | QueryException $e) {
            return $e->getMessage();
        }
    }
     public function ailistcommitcheck(Request $request) {
        try {
            $item = UserPersonalDetail::simplePaginate(2);
            return view('user_personal_details_list', ['item' => $item]);

        } catch (Exception | Throwable | QueryException $e) {
            return $e->getMessage();
        }
    }

    public function Ajaxlist(Request $request) {
        try {
            $search_key = $request->search ? $request->search : '';
            $item = new UserPersonalDetail();

            if (!empty($search_key)) {
                $item = $item->where(function($q) use ($search_key) {
                    $q->where('data', 'LIKE', "%{$search_key}%");
                });
            }

            $item = $item->paginate(2);
            $table = '';

            foreach ($item as $value) {
                $keys = array_keys($value->data['customer_name']);
                $table .= '<tr><td>' . $value->id . '</td><td>' . $value->created_at . '</td><td><table><tr><th>Customer ID</th><th>Customer Name</th><th>Email</th><th>Phone number</th><th>Address</th><th>Status</th></tr>';

                foreach ($keys as $key) {
                    $status = ($value->data['status'][$key] == 1) ? 'Active' : 'In-Active';
                    $table .= '<tr><td>' . $value->data['emp_id'][$key] . '</td><td>' . $value->data['customer_name'][$key] . '</td><td>' . $value->data['customer_email'][$key] . '</td><td>' . $value->data['customer_mobile'][$key] . '</td><td>' . $value->data['address'][$key] . '</td><td>' . $status . '</td></tr>';
                }

                $table .= '</table></tr>';
            }

            $response = [
                'table' => $table,
                'pagination' => (string)$item->links(),
            ];

            return $response;

        } catch (Exception | Throwable | QueryException $e) {
            return $e->getMessage();
        }
    }

    public function ajaxPagination(Request $request)
    {
        $search_key = $request->search ? $request->search : '';
        $data = new UserPersonalDetail();

        if (!empty($search_key)) {
            $data = $data->where(function($q) use ($search_key) {
                $q->where('data', 'LIKE', "%{$search_key}%");
            });
        }

        $data = $data->paginate(2);

        if ($request->ajax()) {
            return view('presult', ['data' => $data]);
        }

        return view('ajaxPagination', ['data' => $data]);
    }

    public function sentResponse($code, $data, $message = null) {
        $response_array = [
            'code' => (string)$code,
            'message' => $message,
            'data' => (!empty($data)) ? $data : [],
        ];

        if ($code == 202 || $code == 201) {
            $httpcode = 200;
        } else if ($code == 204) {
            $httpcode = 200;
        } else if ($code == 422) {
            $httpcode = 422;
        } else if ($code == 403) {
            $httpcode = 403;
        } else {
            $httpcode = $code;
        }

        return response()->json($response_array, $httpcode);
    }
}
