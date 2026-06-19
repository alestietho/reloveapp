<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RajaOngkirControllerV2 extends Controller
{

    public function getDestination(Request $request)
    {
        $apiKey = ('wfNUVxIp5512667c18dfe596Ue2jjNtQ');

        if (empty($apiKey)) {
            return response()->json([
                'error' => true,
                'message' => 'RAJAONGKIR_API_KEY belum diisi di file .env'
            ], 500);
        }

        $search = $request->get('search', ''); // default kosong, bisa diketik oleh user
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search=' . urlencode($search),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'key: wfNUVxIp5512667c18dfe596Ue2jjNtQ',
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($err) {
            return response()->json([
                'error' => true,
                'message' => 'Curl error: ' . $err
            ], 500);
        }

        $data = json_decode($response, true);

        if ($httpCode < 200 || $httpCode >= 300) {
            return response()->json([
                'error' => true,
                'message' => $data['meta']['message'] ?? 'Gagal mengambil data tujuan dari RajaOngkir (HTTP ' . $httpCode . ')',
                'raw' => $data,
            ], $httpCode);
        }

        return response()->json($data);
    }

    public function calculateOngkir(Request $request)
    {
        $apiKey = ('wfNUVxIp5512667c18dfe596Ue2jjNtQ');

        if (empty($apiKey)) {
            return response()->json([
                'error' => true,
                'message' => 'RAJAONGKIR_API_KEY belum diisi di file .env'
            ], 500);
        }

        $origin = $request->input('origin');
        $destination = $request->input('destination');
        $weight = $request->input('weight');
        $courier = $request->input('courier');

        if (empty($origin) || empty($destination) || empty($weight) || empty($courier)) {
            return response()->json([
                'error' => true,
                'message' => 'Field origin, destination, weight, dan courier wajib diisi.'
            ], 422);
        }

        $postData = http_build_query([
            'origin' => $origin,
            'destination' => $destination,
            'weight' => $weight,
            'courier' => $courier,
            'price' => 'lowest'
        ]);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => array(
                'key: wfNUVxIp5512667c18dfe596Ue2jjNtQ',
                'content-type: application/x-www-form-urlencoded',
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($err) {
            return response()->json([
                'error' => true,
                'message' => 'Curl error: ' . $err
            ], 500);
        }

        $data = json_decode($response, true);

        if ($httpCode < 200 || $httpCode >= 300) {
            return response()->json([
                'error' => true,
                'message' => $data['meta']['message'] ?? 'Gagal menghitung ongkir dari RajaOngkir (HTTP ' . $httpCode . ')',
                'raw' => $data,
            ], $httpCode);
        }

        return response()->json($data);
    }
}