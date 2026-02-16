<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// OpenAI API Configuration
// Read API key from environment variable (set in .env file)
$apiKey = getenv('OPENAI_API_KEY');

// Fallback: if environment variable is not set, try to load from .env file manually
if (!$apiKey && file_exists(__DIR__ . '/.env')) {
    $envFile = file_get_contents(__DIR__ . '/.env');
    preg_match('/OPENAI_API_KEY=(.*)/', $envFile, $matches);
    if (isset($matches[1])) {
        $apiKey = trim($matches[1]);
    }
}

define('OPENAI_API_KEY', $apiKey ?: 'your-openai-api-key-here');
define('OPENAI_API_URL', 'https://api.openai.com/v1/chat/completions');

// Handle GET requests for testing
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'success' => true,
        'message' => 'OpenAI Test Case Generator API is running!',
        'version' => '1.0',
        'status' => 'Ready',
        'note' => 'Use POST request with featureName and featureDescription to generate test cases.'
    ]);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method. Use POST.'
    ]);
    exit;
}

// Get form data
$featureName = isset($_POST['featureName']) ? trim($_POST['featureName']) : '';
$featureDescription = isset($_POST['featureDescription']) ? trim($_POST['featureDescription']) : '';

// Validate input
if (empty($featureName) || empty($featureDescription)) {
    echo json_encode([
        'success' => false,
        'error' => 'Feature Name and Feature Description are required.'
    ]);
    exit;
}

// Validate API Key
if (OPENAI_API_KEY === 'your-openai-api-key-here') {
    echo json_encode([
        'success' => false,
        'error' => 'Please configure your OpenAI API key in openai.php'
    ]);
    exit;
}

// Create the prompt for OpenAI
$systemPrompt = "You are an expert in Software Quality Assurance and always create Test Plan. When you are requested to create Test Plan, you must do as following:
1. Create Test Plan with following rules:
   - ID (format: TC-001, TC-002, etc.)
   - Module (the feature/module name)
   - Scenario (clear test scenario description)
   - Label (Positive, Negative, Edge Case, Boundary Condition)
   - Steps (detailed step-by-step testing instructions)
   - Expected Result (what should happen when steps are executed correctly)
   - Severity (Critical, High, Medium, Low)
   - Priority (P1, P2, P3, P4)
2. Make Test Plan in JSON format with the following structure:
[
  {
    \"id\": \"TC-001\",
    \"module\": \"Module Name\",
    \"scenario\": \"Scenario description\",
    \"label\": \"Positive/Negative/Edge Case/Boundary Condition\",
    \"steps\": \"1. Step one 2. Step two 3. Step three\",
    \"expected_result\": \"Expected outcome\",
    \"severity\": \"Critical/High/Medium/Low\",
    \"priority\": \"P1/P2/P3/P4\"
  }
]

Generate comprehensive test cases covering positive scenarios, negative scenarios, edge cases, and boundary conditions. Return ONLY the JSON array without any additional text or markdown formatting.";

$userPrompt = "Create a comprehensive test plan for the following feature:\n\nFeature Name: {$featureName}\n\nFeature Description: {$featureDescription}";

// Prepare the request payload
$data = [
    'model' => 'gpt-4o-mini', // You can change to 'gpt-4' for better results
    'messages' => [
        [
            'role' => 'system',
            'content' => $systemPrompt
        ],
        [
            'role' => 'user',
            'content' => $userPrompt
        ]
    ],
    'temperature' => 0.7,
    'max_tokens' => 2000
];

// Initialize cURL
$ch = curl_init(OPENAI_API_URL);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_API_KEY
]);

// Execute the request
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

// Check for cURL errors
if ($curlError) {
    echo json_encode([
        'success' => false,
        'error' => 'Connection error: ' . $curlError
    ]);
    exit;
}

// Check HTTP response code
if ($httpCode !== 200) {
    $errorResponse = json_decode($response, true);
    $errorMessage = isset($errorResponse['error']['message']) 
        ? $errorResponse['error']['message'] 
        : 'OpenAI API returned error code: ' . $httpCode;
    
    echo json_encode([
        'success' => false,
        'error' => $errorMessage
    ]);
    exit;
}

// Parse the response
$responseData = json_decode($response, true);

if (!isset($responseData['choices'][0]['message']['content'])) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid response from OpenAI API'
    ]);
    exit;
}

// Extract the content
$content = $responseData['choices'][0]['message']['content'];

// Clean up the content (remove markdown code blocks if present)
$content = preg_replace('/```json\s*/', '', $content);
$content = preg_replace('/```\s*/', '', $content);
$content = trim($content);

// Parse the JSON test cases
$testCases = json_decode($content, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to parse test cases: ' . json_last_error_msg(),
        'raw_content' => $content
    ]);
    exit;
}

// Validate test cases structure
if (!is_array($testCases) || empty($testCases)) {
    echo json_encode([
        'success' => false,
        'error' => 'No test cases generated',
        'raw_content' => $content
    ]);
    exit;
}

// Return success response
echo json_encode([
    'success' => true,
    'testCases' => $testCases,
    'totalCases' => count($testCases)
]);
?>
