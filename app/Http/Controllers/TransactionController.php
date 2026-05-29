<?php

namespace App\Http\Controllers;

use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends ApiController
{
    public function index()
    {
        $transactions = Transaction::all();

        return $this->successResponse(TransactionResource::collection($transactions));
    }
}
