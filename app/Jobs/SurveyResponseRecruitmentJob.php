<?php

namespace App\Jobs;

use App\Models\SurveyRecruitment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SurveyResponseRecruitmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $surveyResponseId,
        public array $requestData,
        public array $fileData,
    ) {}

    public function handle(): void
    {
        $recruitmentResponse = null;

        try {
            $http = Http::withHeaders([
                'Accept' => 'application/json',
                'X-API-KEY' => 'QC_yfNYk-rlZsh0qz7KGOHv8enQ0u4CpVScYIeOBrA0',
            ])->timeout(10)->acceptJson();

            foreach ($this->fileData as $field => $files) {
                foreach ($files as $file) {
                    $contents = file_get_contents($file['path']);
                    if ($contents === false) {
                        throw new \RuntimeException('Could not read candidate attachment.');
                    }

                    $http->attach(
                        count($files) > 1 ? $field . '[]' : $field,
                        $contents,
                        $file['name']
                    );
                }
            }

            $response = $http->post(env('RECURITMENT_URL') . '/api/candidates/add', $this->requestData);
            $recruitmentResponse = $response->json();

            if (!$response->successful()) {
                throw new \RuntimeException('There is an error in adding candidate!!');
            }

            if (!($recruitmentResponse['success'] ?? false)) {
                throw new \RuntimeException($recruitmentResponse['message'] ?? 'Candidate add failed.');
            }

            Log::info('Add Candidate successfully', [
                'response' => $recruitmentResponse,
                'request' => $this->requestData,
            ]);

            SurveyRecruitment::create([
                'survey_response_id' => $this->surveyResponseId,
                'status' => 'Added',
                'message' => 'Candidate added successfully.',
                'errors' => null,
                'success' => true,
                'request' => json_encode($this->requestData),
                'response' => json_encode($recruitmentResponse),
            ]);
        } catch (\Throwable $e) {
            Log::error('Add candidate failed.', [
                'message' => $e->getMessage(),
                'response' => $recruitmentResponse,
                'request' => $this->requestData,
            ]);

            SurveyRecruitment::create([
                'survey_response_id' => $this->surveyResponseId,
                'status' => 'Failed',
                'message' => $e->getMessage(),
                'errors' => $recruitmentResponse['error'] ?? null,
                'success' => false,
                'request' => json_encode($this->requestData),
                'response' => json_encode($recruitmentResponse),
            ]);
        }
    }
}
