<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\FilterPhoneNumbersRequest;
use App\Services\PhoneNumberService; // ✅ تأكد إنك مستورد الـ Service

class PhoneNumberController extends Controller
{
  public function index(FilterPhoneNumbersRequest $request, PhoneNumberService $service)
{
    $phones = $service->getFiltered($request->validated());

    return view('phone_numbers.index', compact('phones'));
}

}
