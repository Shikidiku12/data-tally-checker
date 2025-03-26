<?php

namespace App\Http\Controllers;

use App\Models\LogRecord as ModelLogRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LogRecord extends Controller
{
    public function __invoke(Request $request)
    {
        $logRecordData = ModelLogRecord::get();
        return response()->json([$logRecordData], 200);
    }
}
