<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function candidate(): \App\Models\CandidateProfile
    {
        return request()->user()->candidateProfile()->firstOrFail();
    }

    protected function company(): \App\Models\Company
    {
        return request()->user()->company()->firstOrFail();
    }
}
