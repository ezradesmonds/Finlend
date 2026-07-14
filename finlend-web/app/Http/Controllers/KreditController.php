<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KreditController extends Controller
{
    private const USD_TO_IDR = 16200;

    public function form()
    {
        return view('kredit.form');
    }

    public function hitung(Request $request)
    {
        $fields = [
            'loan_limit', 'Gender', 'approv_in_adv', 'loan_type', 'loan_purpose',
            'Credit_Worthiness', 'open_credit', 'business_or_commercial', 'loan_amount',
            'term', 'Neg_ammortization', 'interest_only', 'lump_sum_payment',
            'construction_type', 'occupancy_type', 'Secured_by', 'total_units', 'income',
            'credit_type', 'Credit_Score', 'co-applicant_credit_type', 'age',
            'submission_of_application', 'Region', 'Security_Type',
        ];

        // Kolom kategorikal dikirim sebagai string, numerik sebagai float
        $cat_fields = [
            'loan_limit','Gender','approv_in_adv','loan_type','loan_purpose',
            'Credit_Worthiness','open_credit','business_or_commercial',
            'Neg_ammortization','interest_only','lump_sum_payment','construction_type',
            'occupancy_type','Secured_by','total_units','credit_type',
            'co-applicant_credit_type','submission_of_application','Region','Security_Type',
        ];

        $features = [];
        foreach ($fields as $f) {
            $val = $request->input($f, 0);
            if (in_array($f, ['income', 'loan_amount'])) {
                $val = ((float) $val) / self::USD_TO_IDR;
            }
            $features[] = in_array($f, $cat_fields) ? (string) $val : (float) $val;
        }

        $payload = [
            'features'     => $features,
            'gaji_bulanan' => ((float) $request->input('income', 0)) / self::USD_TO_IDR,
        ];

        $ch = curl_init('http://127.0.0.1:8000/hitung-kredit');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $hasil = json_decode($response, true) ?? ['error' => 'Gagal terhubung ke AI Engine'];
        $hasil['meta'] = [
            'usd_to_idr' => self::USD_TO_IDR,
        ];

        return view('kredit.hasil', ['hasil' => $hasil]);
    }
}
