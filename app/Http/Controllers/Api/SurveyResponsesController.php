<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SurveyResponseMailBoxJob;
use App\Models\Answer;
use App\Models\Option;
use App\Models\Question;
use App\Models\Responder;
use App\Models\SurveyRecruitment;
use App\Models\SurveyResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SurveyResponsesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Log::info($request);
        // Log::info($request->questionfiles);
        $validator = Validator::make($request->all(), [
            'form_id' => 'required|exists:forms,id',
            'questionanswers' => 'required|array',
            'branch_id' => 'required|exists:branches,id',
        ], [
            'form_id.required' => 'Form ID is required.',
            'form_id.exists' => 'Invalid Form.',
            'questionanswers.required' => 'Answers are required.',
            'questionanswers.array' => 'Answers must be an array.',
            'branch_id.required' => 'From Branch is required.',
            'branch_id.exists' => 'Invalid Branch.',
        ]);

        if($validator->fails()){
            return response()->json(["errors"=>$validator->errors()],422);
        }


        // Start Add Candidates
        $FORM_IDS = [
            "PGHC_CUSTOMER_SURVEY_FORM" => 1,
            "PRO1_GLOBAL_CV_FORM" => 2,
        ];

        $fieldMapping = [
            'Name' => 'name',
            'Phone' => 'phone',
            'NRC' => 'nrc',
            'Address' => 'address',
            'Father Name' => 'father_name',
            'Date Of Birth' => 'date_of_birth',
            'Marital Status' => 'marital_status',
            'Religion' => 'religion',
            'Ethnicity' => 'ethnicity',
            'Height Weight' => 'height_weight',
            'Expected Salary' => 'expected_salary',
            'Education' => 'education',
            'Work Experience' => 'work_experience',
            'Other Trainings' => 'other_trainings',
            'Position' => 'position',
            'Profile Image' => 'profile_image_path',
        ];
        $fileMapping = [
            'Attach CV' => 'cv_file'
        ];
        // End Add Candidates

        DB::beginTransaction();
        try{

            $responder_arr = $this->getResponder($request->questionanswers);
            $responder = Responder::firstOrCreate($responder_arr);
            $surveyresponse = SurveyResponse::create([
                'form_id' => $request->form_id,
                'branch_id' => $request->branch_id,
                'submitted_at' => Carbon::now(),
                'responder_id' => $responder->id
            ]);

            foreach ($request->questionanswers as $questionId => $answerData) {
                $question = Question::find($questionId);
                if (is_array($answerData)) {
                    foreach ($answerData as $optionId) {
                        Answer::create([
                            'survey_response_id' => $surveyresponse->id,
                            'question_id' => $questionId,
                            'option_id' => $optionId,
                        ]);
                    }

                    $apiAnswer = Option::whereIn('id', $answerData)
                    ->pluck('name')
                    ->implode(', ');
                } elseif (is_numeric($answerData) && $question->type != 'text' && $question->type != 'textarea') {
                    Answer::create([
                        'survey_response_id' => $surveyresponse->id,
                        'question_id' => $questionId,
                        'option_id' => $answerData,
                    ]);

                    $apiAnswer = Option::find($answerData)?->name ?: $answerData;
                } else {
                    Answer::create([
                        'survey_response_id' => $surveyresponse->id,
                        'question_id' => $questionId,
                        'text' => $answerData,
                    ]); 

                    $apiAnswer = $answerData;
                }
                
                // if ($form->id == $FORM_IDS["PRO1_GLOBAL_CV_FORM"]) {
                    // Map Answer to Recruitment API
                    $enName = $question->en_name;
                    if (isset($fieldMapping[$enName])) {
                        $reqData[$fieldMapping[$enName]] = $apiAnswer;
                    }
                // }

            }

            // Start Store Other Option Text
            foreach ($request->input('other_texts', []) as $questionId => $text) {
                $otherOptionId = Option::where('question_id', $questionId)
                    ->where('is_other', true)
                    ->value('id');

                if ($otherOptionId === null) {
                    continue;
                }

                Answer::where('survey_response_id', $surveyresponse->id)
                    ->where('question_id', $questionId)
                    ->where('option_id', $otherOptionId)
                    ->update(['text' => trim((string) $text)]);
            }
            // End Store Other Option Text

            // Start Profile
            // $user = Auth::user();
            // $user_id = $user->id;
            $user_id = $responder->id;

            $questionfiles = $request->questionfiles ?? [];
            foreach ($questionfiles as $questionId => $questionfile) {
                $question = Question::find($questionId);
                $apiAnswers = [];
                $apiFiles = [];

                $files = is_array($questionfile) ? $questionfile : [$questionfile];
                foreach ($files as $file) {

                    $fname = $file->getClientOriginalName();
                    $imagenewname = uniqid($user_id) . '_' . $questionId . '_' . $fname;

                    $file->move(public_path("assets/img/surveyresponses"), $imagenewname);

                    $filepath = "assets/img/surveyresponses/" . $imagenewname;
                    $mime = $file->getClientMimeType();

                    Answer::create([
                        'survey_response_id' => $surveyresponse->id,
                        'question_id' => $questionId,
                        'text' => $filepath,
                        'type' => $mime
                    ]);
                    Log::info("Filepath: ".$filepath);
                    $apiAnswers[] = asset($filepath);

                    $apiFiles[] = [
                        'path' => public_path($filepath),
                        'name' => $fname
                    ];
                }

                $apiAnswer = implode(', ', $apiAnswers);
                $enName = $question->en_name;
                if (isset($fieldMapping[$enName])) {
                    $reqData[$fieldMapping[$enName]] = $apiAnswer;
                }else if(isset($fileMapping[$enName])){
                    $fileData[$fileMapping[$enName]] = $apiFiles;
                }
            }

            // End Profile
            DB::commit();
            // dd('hay');


            $form = $surveyresponse->form;
            if($form->email_noti == 3){
                // Email Notification
                $data = [
                    "to" =>  $form->collector_email,
                    "subject" => "New ". $form->title ."Response Received",
                    "surveyresponse" => $surveyresponse,
                    "content" => $request["cmpcontent"] ?? "For HR Team"
                ];
                // Log::info($data);

                dispatch(new SurveyResponseMailBoxJob($data));
            }

            // Start Add Candidates
            if ($form->id == $FORM_IDS["PRO1_GLOBAL_CV_FORM"]) {
                $recruitmentRes = null;
                try {
                    // $url = 'https://pro1rms.sysdevpghc.net/api/candidates/add';
                    $url = env('RECURITMENT_URL') . "/api/candidates/add";

                    $http = Http::withHeaders([
                            'Accept' => 'application/json',
                            'X-API-KEY' => 'QC_yfNYk-rlZsh0qz7KGOHv8enQ0u4CpVScYIeOBrA0',
                        ])->timeout(10)
                        ->acceptJson();

                    foreach ($fileData ?? [] as $field => $files) {
                        foreach ($files as $file) {
                            $http->attach(
                                count($files) > 1 ? $field . '[]' : $field,
                                file_get_contents($file['path']),
                                $file['name']
                            );
                        }
                    }

                    $response = $http->post($url, $reqData);

                    $recruitmentRes = $response->json();

                    if (!$response->successful()) {
                        throw new \Exception('There is an error in adding candidate!!');
                    }


                    if (!($recruitmentRes['success'] ?? false)) {
                        throw new \Exception(
                            $recruitmentRes['message'] ?? 'Candidate add failed.'
                        );
                    }

                    Log::info('Add Candidate successfully', [
                        'response' => $recruitmentRes,
                        'request' => $reqData,
                    ]);

                    
                    SurveyRecruitment::create([
                        'survey_response_id' => $surveyresponse->id,
                        'status' => "Added",
                        'message' => "Candidate added successfully.",
                        'errors' => null,
                        'success' => true,
                        'request' => json_encode($reqData),
                        'response'=> json_encode($recruitmentRes),
                    ]);

                    // return response()->json([
                    //     'success'=>false,
                    //     'message' => "Candidate added successfully.",
                    //     'data' => $reqData,
                    // ]);

                } catch (\Throwable $e) {
                    Log::error("Error: ".$e);

                    Log::error('Add candidate failed.', [
                        'message' => $e->getMessage(),
                        'response' => $recruitmentRes,
                        'request' => $reqData,
                    ]);

                    SurveyRecruitment::create([
                        'survey_response_id' => $surveyresponse->id,
                        'status' => "Failed",
                        'message' => $e->getMessage(),
                        'errors' => $recruitmentRes['error'] ?? null,
                        'success' => false,
                        'request' => json_encode($reqData),
                        'response'=> json_encode($recruitmentRes),
                    ]);

                    // return response()->json([
                    //     'success'=>false,
                    //     'message' => "Failed to add candidate.",
                    //     'data' => $reqData,
                    // ]);
                }
            }
            // End Add Candidates

            return response()->json(['message' => 'Answers saved successfully',"surveyresponse"=>$surveyresponse]);
        }catch (Exception $e) {
            DB::rollBack();
            Log::debug($e->getMessage());

            return response()->json(["error"=>$e->getMessage()]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


    public function dashboard($form_id){
        $totalsurveyresponses = SurveyResponse::where('form_id',$form_id)->count();
        $totalresponsebranches = SurveyResponse::select('branch_id')
                                        ->selectRaw('COUNT(*) as total')
                                        ->groupBy('branch_id')
                                        ->with('branch')
                                        ->where('form_id',$form_id)
                                        ->pluck('total', 'branch_id')
                                        ->count();
        return response()->json([
            "totalresponsebranches" => $totalresponsebranches,
            "totalsurveyresponses" => $totalsurveyresponses,
            "contactsurveyresponses"=> $totalsurveyresponses
        ]);
    }

    public function getResponder($questionAnswers){
        $fillableFields = (new Responder())->getFillable();

        $questionIds = array_keys($questionAnswers);

        $questions = Question::whereIn('id', $questionIds)->get()->keyBy('id');

        // Must include not null field
        $responder = [
            "name" => "Responder"
        ];

        foreach ($questionAnswers as $questionId => $answerValue) {
            if (isset($questions[$questionId])) {
                $fieldName = Str::slug($questions[$questionId]->name);
                $fieldNameEn = Str::slug($questions[$questionId]->en_name);
                if (in_array($fieldName, $fillableFields)) {
                    $responder[$fieldName] = $answerValue;
                }else if(in_array($fieldNameEn, $fillableFields)){
                    $responder[$fieldNameEn] = $answerValue;
                }
            }
        }

        Log::info($responder);
        return $responder;
    }


    public function getdashboarddata(){
        $surveyresponses = SurveyResponse::latest()->take(5)->get();

        $datas = $surveyresponses->map(function($surveyresponse){
            return [
                'id' => $surveyresponse->id,
                'form' => $surveyresponse->form->title ?? 'Unknown',
                'branch' => $surveyresponse->branch->branch_name ?? 'Unknown',
                'created_at' => $surveyresponse->created_at->format('d M Y'),
                'responder' => $surveyresponse->responder->name ?? 'Unknown',
            ];
        });
   
        return response()->json($datas);
    }

}
