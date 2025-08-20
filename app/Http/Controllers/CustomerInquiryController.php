<?php

namespace App\Http\Controllers;

use App\Enums\CustomerInquiryStatus;
use App\Http\Requests\CustomerInquiryRequest;
use App\Repositories\CustomerInquiry\CustomerInquiryInterface;
use Illuminate\Http\Request;

class CustomerInquiryController extends Controller
{
    protected $repo;

    public function __construct(CustomerInquiryInterface $repo,)
    {
        $this->repo           = $repo;
    }

    public function index()
    {
        $inquiries = $this->repo->all(paginate: settings('paginate_value'));
        return view('backend.customer-inquiry.index', compact('inquiries'));
    }

    public function view($id)
    {
        $inquiry = $this->repo->find($id);
        
        $inquiry->update(['status' => CustomerInquiryStatus::Reviewed->value]);

        return view('backend.customer-inquiry.view', compact('inquiry'));
    }

    public function store(CustomerInquiryRequest $request)
    {
        $result = $this->repo->store($request);
        return response()->json($result, $result['status_code']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);
        return response()->json($result, $result['status_code']);
    }
}
