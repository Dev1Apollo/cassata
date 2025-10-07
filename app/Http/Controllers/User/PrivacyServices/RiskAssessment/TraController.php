<?php

// app/Http/Controllers/PrivacyServices/RiskAssessment/TraController.php

namespace App\Http\Controllers\User\PrivacyServices\RiskAssessment;

use App\Http\Controllers\Controller;
use App\Models\Record;
use Illuminate\Http\Request;

class TraController extends Controller
{
    public function index()
    {
        // Fetch records from the database to display in the form
        $records = Record::all();
        $title = 'Transfer Impact Assessment (TIA) Register';

        return view('user.privacy_services.risk_assessment.tra', compact('records', 'title'));
    }

    public function store(Request $request)
    {
        // Validate and store the incoming data
        $data = $request->validate([
            'description_of_data_transfer.*' => 'required|string',
            'recipient_organization.*' => 'required|string',
            'data_categories_shared.*' => 'required|string',
            'purpose_of_sharing.*' => 'required|string',
            'notification_procedures.*' => 'required|string',
            'destruction_request_procedures.*' => 'required|string',
            'notes.*' => 'required|string',
        ]);

        foreach ($data['description_of_data_transfer'] as $index => $description) {
            Record::create([
                'reference_number' => $this->generateReferenceNumber(),
                'date' => now()->format('Y-m-d'),
                'description_of_data_transfer' => $description,
                'recipient_organization' => $data['recipient_organization'][$index],
                'data_categories_shared' => $data['data_categories_shared'][$index],
                'purpose_of_sharing' => $data['purpose_of_sharing'][$index],
                'notification_procedures' => $data['notification_procedures'][$index],
                'destruction_request_procedures' => $data['destruction_request_procedures'][$index],
                'notes' => $data['notes'][$index],
            ]);
        }

        return redirect()->route('user.risk_assessment.tra')->with('success', 'Records saved successfully!');
    }

    private function generateReferenceNumber()
    {
        // Fetch the latest record to determine the next reference number
        $latest = Record::latest('id')->first();
        $nextId = $latest ? $latest->id + 1 : 1;
        return 'TR-' . str_pad($nextId, 4, '0', STR_PAD_LEFT); // Format: TR-0001
    }
}
