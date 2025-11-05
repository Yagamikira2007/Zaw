<?php

date_default_timezone_set('Asia/Yangon');

// =========================================================================
// === ADVANCED MUSIC BOT (YOUTUBE + SPOTIFY) - BY GEMINI AI FOR USER ===
// =========================================================================

// --- CONFIGURATION ---
define('BOT_TOKEN', '7792891027:AAEgOYmbqUm3qz222cVu3BtaoQ4SkRxxR_4'); // <-- YOUR BOT TOKEN HERE
define('ADMIN_ID', '6468293575'); // <-- YOUR TELEGRAM USER ID/ <-- YOUR TELEGRAM USER ID
$config = [
    'bot_token' => BOT_TOKEN,
    'required_channels' => ['@Yagami_xlight', '@movie_mmsb'],
    'cooldown_time'     => 10, // User cooldown in seconds
    'max_search_results'=> 10, // Maximum search results to display
    'data_file'         => __DIR__ . '/advanced_bot_data.json', // User data file
    'session_timeout'   => 600, // Search session timeout in seconds (10 minutes)
];
// =========================================================================
// === SPOTIFY LYRICS FEATURE ===
// ==================================================

// Add this function to handle lyrics fetching



// --- LANGUAGE STRINGS ---
$lang = [
    'en' => [
        'welcome' => "🎶 **Welcome to the [Music Bot](https://t.me/khinXZaw_musicbot)\n\nI can download songs from both **YouTube** and **Spotify** for you.\n\n**How to use:**\n1. Send me a **YouTube or Spotify song link**.\n2. Type a **song name** to search.\n\nThis bot is a fusion of two powerful engines.\n🔧 *Developed by @ItachiXCoder*",
        'restricted' => "🔒 **Access Restricted**\n\nTo use this bot, you must join our channels first:\n%s\n\nAfter joining, click the button below to verify.",
        'processing' => "⚙️ Processing your *%s* link...",
        'no_results' => "❌ No results found on %s for '%s'.",
        'cooldown' => "⏳ Please wait %d seconds before making another request.",
        'stats' => "📊 **Bot Statistics**\n\n👥 Total Users: **%d**",
        'verify_success' => "✅ Membership Verified! Welcome!",
        'verify_fail' => "❌ You haven't joined all required channels yet. Please join and try again.",
        'search_prompt' => "🤔 Where would you like to search for '%s'?",
        'yt_result' => "<b>🎬 Title:</b> %s\n<b>🎤 Author:</b> %s\n<a href=\"%s\">‍</a>",
        'sp_result' => "<b>🎵 Song:</b> %s\n<b>🎤 Artist:</b> %s\n<b>💿 Album:</b> %s\n<b>⏱ Duration:</b> %s\n<a href=\"%s\">‍</a>",
        'download_preparing' => "⬇️ Preparing %s download...",
        'session_expired' => "❌ Your search session has expired. Please search again.",
        'invalid_command' => "Invalid navigation command.",
        'invalid_selection' => "Invalid video selection.",
        'download_failed' => "❌ Failed to process the audio file. Please try again later.",
        'choose_lang' => "🌍 Please choose your language:",
        'broadcast_start' => "📢 Broadcast started to %d users...",
        'broadcast_progress' => "📢 Broadcast progress: %d/%d users (%d%%)",
        'broadcast_complete' => "✅ Broadcast completed! Sent to %d/%d users.",
        'broadcast_canceled' => "❌ Broadcast canceled by user.",
        'broadcast_input' => "📢 Please send the message you want to broadcast (text, photo, audio, video, document, etc.):",
        'broadcast_confirm' => "📢 Are you sure you want to broadcast this message to %d users?\n\nMessage preview:\n%s",
        'update_sent' => "🔄 Update notification sent to users.",
        'update_input' => "✍️ Please send the update message you want to notify users about:",
        'admin_help' => "👨‍💻 *Admin Commands:*\n\n/broadcast - Send message to all users\n/update - Notify users about an update\n/stats - Show bot statistics\n\n🔧 Bot Version: 2.0",
        'unsupported_media' => "❌ Unsupported media type for broadcasting.",
        'broadcast_caption' => "📢 Announcement from admin",
        'api_error' => '❌ Failed to get download link',
        'file_too_large' => '❌ File exceeds 1GB limit',
        'large_file_remote' => '📦 Sending large file (this may take a while)...',
        'size_mismatch' => '⚠️ File size mismatch detected',
        'send_failed' => '❌ Failed to send video',
        'download_error' => '❌ Error processing video',
        'join_channel' => '💐 Join Our Channel',
        'try_again' => '🔄 Download',
                'lyrics_loading' => "🎵 Loading lyrics...",
        'lyrics_not_found' => "❌ Lyrics not found for this track.",
        'lyrics_error' => "❌ Failed to fetch lyrics.",
        'lyrics_title' => "🎤 **%s** - *%s*\n\n",
        'show_lyrics' => "📝 Show Lyrics",
        'lyrics_too_long' => "📝 Lyrics are too long to display fully. Showing first 1000 characters...",
    ],
    'my' => [
        'welcome' => "🎶 **သီချင်းဘော့ကနေကြိုဆိုပါတယ်** [Music Bot](https://t.me/khinXZaw_musicbot)\n\nကျွန်တော်က **YouTube** နဲ့ **Spotify** ကသီချင်းတွေကိုဒေါင်းလုပ်ဆွဲပေးနိုင်ပါတယ်။\n\n**ဘယ်လိုသုံးမလဲ:**\n1. **YouTube ဒါမှမဟုတ် Spotify သီချင်းလင့်ခ်** ပို့ပေးပါ\n2. **သီချင်းနာမည်** ရိုက်ရှာပါ\n\n🔧 *Developed by @ItachiXCoder*",
        'restricted' => "🔒 **အသုံးပြုခွင့်ကန့်သတ်ထားပါသည်**\n\nဘော့ကိုအသုံးပြုရန် အောက်ပါချန်နယ်များကိုဝင်ရောက်ထားရပါမည်:\n%s\n\nဝင်ရောက်ပြီးပါက အောက်က ခလုတ်ကိုနှိပ်ပြီးအတည်ပြုပေးပါ ။",
        'processing' => "⚙️ *%s* လင့်ခ်ကိုလုပ်ဆောင်နေပါတယ်...",
        'no_results' => "❌ '%s' အတွက် %s မှာရလဒ်မတွေ့ပါ။",
        'cooldown' => "⏳ နောက်တစ်ကြိမ်တောင်းဆိုချင်ရင် %d စက္ကန့်စောင့်ပေးပါ။",
        'stats' => "📊 **ဘော့စာရင်းဇယား**\n\n👥 အသုံးပြုသူစုစုပေါင်း: **%d**",
        'verify_success' => "✅ အတည်ပြုပြီးပါပြီ! ကြိုဆိုပါတယ်!",
        'verify_fail' => "❌ သင်သည်လိုအပ်သောချန်နယ်အားလုံးကိုမဝင်ရောက်ရသေးပါ။ ကျေးဇူးပြု၍ဝင်ရောက်ပြီးမှပြန်ကြိုးစားပါ။",
        'search_prompt' => "🤔 '%s' ကိုဘယ်နေရာမှာရှာချင်ပါသလဲ?",
        'yt_result' => "<b>🎬 ခေါင်းစဉ်:</b> %s\n<b>🎤 တေးရေး:</b> %s\n<a href=\"%s\">‍</a>",
        'sp_result' => "<b>🎵 သီချင်း:</b> %s\n<b>🎤 အဆိုရှင်:</b> %s\n<b>💿 အယ်လ်ဘမ်:</b> %s\n<b>⏱ အချိန်:</b> %s\n<a href=\"%s\">‍</a>",
        'download_preparing' => "⬇️ %s ဒေါင်းလုပ်ဆွဲဖို့ပြင်ဆင်နေပါတယ်...",
        'session_expired' => "❌ သင့်ရဲ့ရှာဖွေမှုအချိန်ကုန်သွားပါပြီ။ ကျေးဇူးပြု၍ပြန်ရှာပါ။",
        'invalid_command' => "မှားယွင်းသောညွှန်ကြားချက်။",
        'invalid_selection' => "မှားယွင်းသောဗီဒီယိုရွေးချယ်မှု။",
        'download_failed' => "❌ သီချင်းဖိုင်ကိုလုပ်ဆောင်ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။",
        'choose_lang' => "🌍 ကျေးဇူးပြု၍သင့်ရဲ့ဘာသာစကားကိုရွေးချယ်ပါ:",
        'broadcast_start' => "📢 အသုံးပြုသူ %d ဦးထံသို့ထုတ်လွှင့်ခြင်းစတင်ပြီး...",
        'broadcast_progress' => "📢 ထုတ်လွှင့်မှုအခြေအနေ: %d/%d ဦး (%d%%)",
        'broadcast_complete' => "✅ ထုတ်လွှင့်မှုပြီးမြောက်ပြီး! %d/%d ဦးထံသို့ပေးပို့ပြီးပါပြီ။",
        'broadcast_canceled' => "❌ ထုတ်လွှင့်မှုကိုအသုံးပြုသူမှပယ်ဖျက်လိုက်ပါပြီ။",
        'broadcast_input' => "📢 ထုတ်လွှင့်လိုသောစာသားကိုပေးပို့ပါ (စာသား၊ ဓာတ်ပုံ၊ အသံ၊ ဗီဒီယို၊ ဖိုင် စသည်):",
        'broadcast_confirm' => "📢 အသုံးပြုသူ %d ဦးထံသို့ဤစာကိုထုတ်လွှင့်လိုပါသလား?\n\nစာတိုရှင်းလင်းချက်:\n%s",
        'update_sent' => "🔄 အသုံးပြုသူများထံသို့အပ်ဒိတ်အကြောင်းကြားချက်ပေးပို့ပြီးပါပြီ။",
        'update_input' => "✍️ အသုံးပြုသူများအားအကြောင်းကြားလိုသောအပ်ဒိတ်စာကိုပေးပို့ပါ:",
        'admin_help' => "👨‍💻 *အက်မင်အမိန့်များ:*\n\n/broadcast - အသုံးပြုသူအားလုံးထံစာပို့ပါ\n/update - အသုံးပြုသူများအားအပ်ဒိတ်အကြောင်းကြားပါ\n/stats - ဘော့စာရင်းဇယားများကိုကြည့်ပါ\n\n🔧 Bot Version: 2.0",
        'unsupported_media' => "❌ ထုတ်လွှင့်ရန်မပြုလုပ်နိုင်သောမီဒီယာအမျိုးအစား။",
        'broadcast_caption' => "📢 အက်မင်မှကြေငြာချက်",
        'api_error' => '❌ ဒေါင်းလုပ်လင့်ခ်ရယူရန်မအောင်မြင်ပါ',
        'file_too_large' => '❌ ဖိုင်အရွယ်အစား 1GB ထက်ကျော်လွန်နေပါသည်',
        'large_file_remote' => '📦 ဖိုင်အရွယ်အစားကြီးမားသောကြောင့် အချိန်အနည်းငယ်ကြာမည်...',
        'size_mismatch' => '⚠️ ဖိုင်အရွယ်အစား ကိုက်ညီမှုမရှိပါ',
        'send_failed' => '❌ ဗီဒီယိုပို့ရန်မအောင်မြင်ပါ',
        'download_error' => '❌ ဗီဒီယိုလုပ်ဆောင်ရာတွင်အမှားတစ်ခုဖြစ်နေပါသည်',
        'join_channel' => '💐 ကျွန်ုပ်တို့၏ချန်နယ်ကိုဝင်ရောက်ပါ',
        'try_again' => '🔄 ဒေါင်းလုပ်မည်',
               'lyrics_loading' => "🎵 သီချင်းစာသားများရယူနေပါသည်...",
        'lyrics_not_found' => "❌ ဤသီချင်းအတွက်သီချင်းစာသားများမတွေ့ရှိပါ။",
        'lyrics_error' => "❌ သီချင်းစာသားများရယူရန်မအောင်မြင်ပါ။",
        'lyrics_title' => "🎤 **%s** - *%s*\n\n",
        'show_lyrics' => "📝 သီချင်းစာသားများကြည့်ရှုရန်",
        'lyrics_too_long' => "📝 သီချင်းစာသားများအရမ်းရှည်လွန်းနေပါသည်။ ပထမစာလုံး ၁၀၀၀ ကိုပြသထားပါသည်...",
    ]
];

// --- EXTERNAL API ENDPOINTS ---
$apiEndpoints = [
    'Youtube'  => 'https://zawmyo123.serv00.net/api/ytsearch.php?query=',
    'youtube_info'    => 'https://zawmyo123.serv00.net/youtube/yt_v2.php?action=generate&url=',
    'youtube_download'=> 'https://mp3.manzoor76b.workers.dev/?url=',
    'spotify_api'     => 'https://song-coral.vercel.app/spotify/',
       'lyrics_api'      => 'https://zawmyo123.serv00.net/api/lyrics.php?track_id='
];



// Prevent script termination if the client closes the connection
ignore_user_abort(true);
set_time_limit(0);

// Process incoming update
$update = json_decode(file_get_contents('php://input'), true);

// If the update is invalid, exit immediately.
if (!$update) {
    http_response_code(400); // Bad Request
    error_log("Invalid or empty update received.");
    exit;
}

// Send a 200 OK response to Telegram to avoid timeouts. The script continues execution.
if (is_callable('fastcgi_finish_request')) {
    http_response_code(200);
    fastcgi_finish_request();
} else {
    header("Content-Length: 0");
    header("Connection: close");
    flush();
}

// Main update router
handleUpdate($update, $config, $apiEndpoints, $lang);

// --- DATA & FILE FUNCTIONS ---
function getData($dataFile) {
    $defaultData = ['users' => [], 'userStates' => [], 'cooldowns' => [], 'userLangs' => [], 'adminStates' => []];
    if (!file_exists($dataFile)) {
        if (file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT)) === false) {
            error_log("Failed to create data file at " . $dataFile);
            return $defaultData;
        }
    }
    $content = file_get_contents($dataFile);
    if ($content === false) {
        error_log("Failed to read data file: " . $dataFile);
        return $defaultData;
    }
    $data = json_decode($content, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error in getData: " . json_last_error_msg());
        return $defaultData;
    }
    return array_merge($defaultData, $data);
}

function saveData($data, $dataFile) {
    if (file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
        error_log("Failed to save data to file: " . $dataFile);
        return false;
    }
    return true;
}

function saveUser($userId, $username, $firstName, $lastName, $config) {
    if (!is_numeric($userId)) return false;
    $data = getData($config['data_file']);
    $userExists = false;
    foreach ($data['users'] as &$user) {
        if ($user['userId'] == $userId) {
            $user['username'] = $username ?? '';
            $user['firstName'] = $firstName ?? '';
            $user['lastName'] = $lastName ?? '';
            $user['lastActive'] = date('Y-m-d H:i:s');
            $userExists = true;
            break;
        }
    }
    unset($user);
    if (!$userExists) {
        $data['users'][] = [
            'userId' => (int)$userId, 
            'username' => $username ?? '', 
            'firstName' => $firstName ?? '', 
            'lastName' => $lastName ?? '', 
            'joinDate' => date('Y-m-d H:i:s'), 
            'lastActive' => date('Y-m-d H:i:s')
        ];
    }
    return saveData($data, $config['data_file']);
}

function getUserLanguage($userId, $config) {
    $data = getData($config['data_file']);
    return $data['userLangs'][$userId] ?? 'en'; // Default to English
}

function setUserLanguage($userId, $langCode, $config) {
    $data = getData($config['data_file']);
    $data['userLangs'][$userId] = $langCode;
    return saveData($data, $config['data_file']);
}

function autoDeleteSearchResults($config) {
    $data = getData($config['data_file']);
    $currentTime = time();
    $expirationTime = $config['session_timeout']; // 10 minutes in seconds

    foreach ($data['userStates'] as $userId => $state) {
        if (isset($state['lastActivity'])) {
            $lastActivity = strtotime($state['lastActivity']);
            if (($currentTime - $lastActivity) > $expirationTime) {
                unset($data['userStates'][$userId]);
            }
        }
    }

    return saveData($data, $config['data_file']);
}

// --- TELEGRAM API FUNCTIONS ---
function apiRequest($method, $params = []) {
    $url = "https://api.telegram.org/bot" . BOT_TOKEN . "/" . $method;
    $handle = curl_init($url);
    if ($handle === false) {
        error_log("Failed to initialize cURL for method: $method");
        return ['ok' => false, 'description' => 'cURL initialization failed'];
    }
    
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $params,
        CURLOPT_HTTPHEADER => is_string($params) ? ["Content-Type: application/json"] : [],
        CURLOPT_FAILONERROR => true
    ];
    
    curl_setopt_array($handle, $options);
    
    $response = curl_exec($handle);
    $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
    
    if ($response === false || $httpCode !== 200) {
        $error = curl_error($handle);
        error_log("API request failed ($method): $error (HTTP $httpCode)");
        curl_close($handle);
        return ['ok' => false, 'description' => $error, 'http_code' => $httpCode];
    }
    
    curl_close($handle);
    $decoded = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error for method $method: " . json_last_error_msg());
        return ['ok' => false, 'description' => 'Invalid JSON response'];
    }
    
    return $decoded;
}

function sendMessage($chat_id, $text, $keyboard = null, $parse_mode = "HTML") {
    $params = [
        'chat_id' => $chat_id, 
        'text' => $text, 
        'parse_mode' => $parse_mode, 
        'disable_web_page_preview' => true
    ];
    if ($keyboard) $params['reply_markup'] = json_encode(['inline_keyboard' => $keyboard]);
    return apiRequest('sendMessage', $params);
}

function editMessageText($chat_id, $message_id, $text, $keyboard = null, $parse_mode = "HTML") {
    $params = [
        'chat_id' => $chat_id, 
        'message_id' => $message_id, 
        'text' => $text, 
        'parse_mode' => $parse_mode
    ];
    if ($keyboard) $params['reply_markup'] = json_encode(['inline_keyboard' => $keyboard]);
    return apiRequest('editMessageText', $params);
}
function editMessageCaption($chat_id, $message_id, $caption, $keyboard = null, $parse_mode = "HTML") {
    $params = [
        'chat_id' => $chat_id, 
        'message_id' => $message_id, 
        'caption' => $caption, 
        'parse_mode' => $parse_mode
    ];
    if ($keyboard) $params['reply_markup'] = json_encode(['inline_keyboard' => $keyboard]);
    return apiRequest('editMessageCaption', $params);
}

function deleteMessage($chatId, $messageId) {
    return apiRequest('deleteMessage', [
        'chat_id' => $chatId,
        'message_id' => $messageId
    ]);
}

function answerCallbackQuery($callback_id, $text = '', $show_alert = false) {
    return apiRequest('answerCallbackQuery', [
        'callback_query_id' => $callback_id,
        'text' => $text,
        'show_alert' => $show_alert
    ]);
}

function sendChatAction($chat_id, $action) {
    return apiRequest('sendChatAction', [
        'chat_id' => $chat_id,
        'action' => $action
    ]);
}

function forwardMessage($chat_id, $from_chat_id, $message_id) {
    return apiRequest('forwardMessage', [
        'chat_id' => $chat_id,
        'from_chat_id' => $from_chat_id,
        'message_id' => $message_id
    ]);
}

function copyMessage($chat_id, $from_chat_id, $message_id, $caption = null, $parse_mode = null, $reply_markup = null) {
    $params = [
        'chat_id' => $chat_id,
        'from_chat_id' => $from_chat_id,
        'message_id' => $message_id
    ];
    if ($caption) $params['caption'] = $caption;
    if ($parse_mode) $params['parse_mode'] = $parse_mode;
    if ($reply_markup) $params['reply_markup'] = $reply_markup;
    return apiRequest('copyMessage', $params);
}
function recognizeAudio($file_id, $chat_id, $userLang) {
    sendChatAction($chat_id, 'typing');
    
    $auddApiToken = '1ba0af3b75a90ab1efc82c48a63bafe4';
    
    $fileResponse = apiRequest('getFile', ['file_id' => $file_id]);
    if (!$fileResponse['ok'] || !isset($fileResponse['result']['file_path'])) {
        $errorMsg = ($userLang == 'my') ? 
            "❌ အသံဖိုင်ရယူ၍မရပါ" : 
            "❌ Failed to get audio file";
        sendMessage($chat_id, $errorMsg);
        return;
    }
    
    $filePath = $fileResponse['result']['file_path'];
    $audioUrl = "https://api.telegram.org/file/bot" . BOT_TOKEN . "/" . $filePath;
    
    $apiUrl = "https://api.audd.io/";
    $postData = [
        'url' => $audioUrl,
        'api_token' => $auddApiToken,
        'return' => 'spotify,deezer'
    ];
    
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $response = curl_exec($ch);
    curl_close($ch);
    
    if (!$response) {
        $errorMsg = ($userLang == 'my') ? 
            "❌ ဝန်ဆောင်မှုချိတ်ဆက်မရပါ" : 
            "❌ Service connection failed";
        sendMessage($chat_id, $errorMsg);
        return;
    }
    
    $data = json_decode($response, true);
    
    if (!$data || $data['status'] !== 'success' || empty($data['result'])) {
        $errorMsg = ($userLang == 'my') ? 
            "❌ သီချင်းမှတ်မိခြင်းမရှိပါ" : 
            "❌ Song not recognized";
        sendMessage($chat_id, $errorMsg);
        return;
    }
    
    $songInfo = $data['result'];
    $songTitle = $songInfo['title'] ?? ($userLang == 'my' ? 'မသိ' : 'Unknown');
    
    // Prepare the inline keyboard
    $keyboard = [
        [
            ['text' => '🎵 ' . ($userLang == 'my' ? 'Spotify တွင်ရှာမည်' : 'Search on Spotify'), 'callback_data' => 'search_sp|' . $songTitle],
            ['text' => '🎬 ' . ($userLang == 'my' ? 'YouTube တွင်ရှာမည်' : 'Search on YouTube'), 'callback_data' => 'search_yt|' . $songTitle]
        ]
    ];
    
    $spotifyLink = $songInfo['spotify']['external_urls']['spotify'] ?? '';
    $deezerLink = $songInfo['deezer']['link'] ?? '';
    
    if ($userLang == 'my') {
        $message = "🎵 ဖော်ထုတ်ထားသောသီချင်း:\n\n" .
            "<b>သီချင်းအမည်:</b> " . $songTitle . "\n" .
            "<b>အဆိုရှင်:</b> " . ($songInfo['artist'] ?? 'မသိ') . "\n" .
            "<b>အယ်လ်ဘမ်:</b> " . ($songInfo['album'] ?? 'မသိ');
        
    } else {
        $message = "🎵 Recognized Song:\n\n" .
            "<b>Title:</b> " . $songTitle . "\n" .
            "<b>Artist:</b> " . ($songInfo['artist'] ?? 'Unknown') . "\n" .
            "<b>Album:</b> " . ($songInfo['album'] ?? 'Unknown');

    }
    
    sendMessage($chat_id, $message, $keyboard, 'HTML');
}
function downloadFile($url, $path) {
    $fp = fopen($path, 'w+');
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 300);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    curl_exec($ch);
    curl_close($ch);
    fclose($fp);
}
function sendAudioStream($chat_id, $audio_url, $title = null, $duration = null, $thumbnail_url = null, $performer = null, $lang = 'en', $keyboard = null) {
    global $lang;
    $userLang = is_array($lang) ? 'en' : $lang; // Fallback to English if $lang is not set
    
    sendChatAction($chat_id, 'upload_audio');

    
    try {
        $caption = $userLang == 'my' ? 
            '🎧 [Music Bot](https://t.me/khinXZaw_musicbot) မှဒေါင်းလုပ်ဆွဲပြီး | 🔧 Powered by @ItachiXCoder' :
            '🎧 Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot) | 🔧 Powered by @ItachiXCoder';
        
        // Check file size without downloading
        $headers = get_headers($audio_url, 1);
        $fileSize = isset($headers['Content-Length']) ? $headers['Content-Length'] : 0;
        
        // If file is too large (over 50MB), send as external link
        if ($fileSize > 50 * 1024 * 1024) {
            $message = $userLang == 'my' ? 
                "🎧 သီချင်းဖိုင်အရွယ်အစားကြီးနေပါသည်။ အောက်ပါလင့်မှတိုက်ရိုက်နားထောင်နိုင်ပါသည်။\n\n🔗 [သီချင်းလင့်ခ်](".$audio_url.")" :
                "🎧 The audio file is too large. You can stream it directly from this link:\n\n🔗 [Audio Link](".$audio_url.")";
            
            sendMessage($chat_id, $message, null, ['inline_keyboard' => $keyboard]);
            return ['ok' => true];
        }
        
        // Stream the audio file instead of downloading it completely
        $boundary = uniqid();
        $headers = [
            "Content-Type: multipart/form-data; boundary=$boundary",
        ];

        $data = "--$boundary\r\n";
        $data .= "Content-Disposition: form-data; name=\"chat_id\"\r\n\r\n$chat_id\r\n";
        $data .= "--$boundary\r\n";
        $data .= "Content-Disposition: form-data; name=\"audio\"; filename=\"audio.mp3\"\r\n";
        $data .= "Content-Type: audio/mpeg\r\n\r\n";
        $body = $data;

        $tempStream = fopen($audio_url, 'r');
        if (!$tempStream) {
            throw new Exception("Failed to open audio stream from URL");
        }

        while (!feof($tempStream)) {
            $body .= fread($tempStream, 8192); // Append audio data in chunks
        }
        fclose($tempStream);

        $body .= "\r\n--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"caption\"\r\n\r\n$caption\r\n";
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"parse_mode\"\r\n\r\nMarkdown\r\n";
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"reply_markup\"\r\n\r\n" . json_encode(['inline_keyboard' => $keyboard]) . "\r\n";
        
        // Add optional fields if they exist
        if ($title) {
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"title\"\r\n\r\n$title\r\n";
        }
        if ($duration) {
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"duration\"\r\n\r\n$duration\r\n";
        }
        if ($performer) {
            $body .= "--$boundary\r\n";
            $body .= "Content-Disposition: form-data; name=\"performer\"\r\n\r\n$performer\r\n";
        }
        
        // Handle thumbnail if available
        if ($thumbnail_url) {
            $thumbContent = @file_get_contents($thumbnail_url);
            if ($thumbContent !== false) {
                $body .= "--$boundary\r\n";
                $body .= "Content-Disposition: form-data; name=\"thumb\"; filename=\"thumb.jpg\"\r\n";
                $body .= "Content-Type: image/jpeg\r\n\r\n";
                $body .= $thumbContent;
                $body .= "\r\n";
            }
        }
        
        $body .= "--$boundary--";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot" . BOT_TOKEN . "/sendAudio");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception("cURL error: $error");
        }
        
        curl_close($ch);
        return json_decode($response, true);
        
    } catch (Exception $error) {
        error_log("sendAudioStream Error: " . $error->getMessage());
        
        $errorMsg = $userLang == 'my' ? 
            "❌ သီချင်းဖိုင်ကိုလုပ်ဆောင်ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to process the audio file. Please try again later.";
            
        sendMessage($chat_id, $errorMsg);
        return ['ok' => false, 'error' => $error->getMessage()];
    }
}

function sendVideoStream($chat_id, $video_url, $title = null, $duration = null, $thumbnail_url = null, $caption = null, $lang = 'en', $message_id = null) {
    global $lang;
    $userLang = is_array($lang) ? 'en' : $lang; // Fallback to English if $lang is not set
    
    sendChatAction($chat_id, 'upload_video');
    
    $keyboard = [
        [['text' => "💐 Join Our Channel", 'url' => "https://t.me/Yagami_xlight"]]
    ];
    
    // Handle YouTube redirector URLs
    
    // Check file size first
    $headers = get_headers($video_url, 1);
    $fileSize = isset($headers['Content-Length']) ? (int)$headers['Content-Length'] : 0;
    
    if ($fileSize > 50 * 1024 * 1024) { // 50MB limit
        $errorMsg = $userLang == 'my' ? 
            "❌ ဗီဒီယိုဖိုင်ကိုလုပ်ဆောင်ရန်မအောင်မြင်ပါ။ ဖိုင်အရွယ်အစား 50MB ထက်ကျော်လွန်နေပါသည်။" :
            "❌ Failed to process the video file. File size exceeds 50MB limit.";
            
        sendMessage($chat_id, $errorMsg);
        return ['ok' => false, 'error' => "File size exceeds 50MB limit"];
    }
    
    $captionText = $caption ?: ($userLang == 'my' ? 
        '🎬 [Music Bot](https://t.me/khinXZaw_musicbot) မှဒေါင်းလုပ်ဆွဲပြီး | 🔧 Powered by @ItachiXCoder' :
        '🎬 Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot) | 🔧 Powered by @ItachiXCoder');
    
    // Prepare the thumbnail
    $thumbContent = @file_get_contents($thumbnail_url);
    if ($thumbContent === false) {
        // Use a default thumbnail if the provided one fails
        $thumbContent = file_get_contents("https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg");
    }
    
    // Stream the video file instead of downloading it completely
    $boundary = uniqid();
    $headers = [
        "Content-Type: multipart/form-data; boundary=$boundary",
    ];

    $data = "--$boundary\r\n";
    $data .= "Content-Disposition: form-data; name=\"chat_id\"\r\n\r\n$chat_id\r\n";
    $data .= "--$boundary\r\n";
    $data .= "Content-Disposition: form-data; name=\"video\"; filename=\"video.mp4\"\r\n";
    $data .= "Content-Type: video/mp4\r\n\r\n";
    $body = $data;

    $videoStream = fopen($video_url, 'r');
    if (!$videoStream) {
        $errorMsg = $userLang == 'my' ? 
            "❌ ဗီဒီယိုဖိုင်ကိုလုပ်ဆောင်ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to process the video file. Please try again later.";
            
        sendMessage($chat_id, $errorMsg);
        return ['ok' => false, 'error' => "Failed to open video stream from URL"];
    }

    while (!feof($videoStream)) {
        $body .= fread($videoStream, 8192); // Append video data in chunks
    }
    fclose($videoStream);

    $body .= "\r\n--$boundary\r\n";
    $body .= "Content-Disposition: form-data; name=\"thumb\"; filename=\"thumb.jpg\"\r\n";
    $body .= "Content-Type: image/jpeg\r\n\r\n";
    $body .= $thumbContent;
    $body .= "\r\n--$boundary\r\n";
    $body .= "Content-Disposition: form-data; name=\"caption\"\r\n\r\n$captionText\r\n";
    $body .= "--$boundary\r\n";
    $body .= "Content-Disposition: form-data; name=\"parse_mode\"\r\n\r\nMarkdown\r\n";
    $body .= "--$boundary\r\n";
    $body .= "Content-Disposition: form-data; name=\"supports_streaming\"\r\n\r\ntrue\r\n";
    $body .= "--$boundary\r\n";
    $body .= "Content-Disposition: form-data; name=\"reply_markup\"\r\n\r\n" . json_encode(['inline_keyboard' => $keyboard]) . "\r\n";
    
    // Add optional fields if they exist
    if ($title) {
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"title\"\r\n\r\n$title\r\n";
    }
    if ($duration) {
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"duration\"\r\n\r\n$duration\r\n";
    }
    
    // If message_id is provided, edit the existing message
    if ($message_id) {
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"message_id\"\r\n\r\n$message_id\r\n";
        $apiMethod = 'editMessageMedia';
        
        $media = [
            'type' => 'video',
            'media' => 'attach://video',
            'thumb' => 'attach://thumb',
            'caption' => $captionText,
            'parse_mode' => 'Markdown'
        ];
        
        if ($title) $media['title'] = $title;
        if ($duration) $media['duration'] = $duration;
        
        $body .= "--$boundary\r\n";
        $body .= "Content-Disposition: form-data; name=\"media\"\r\n\r\n" . json_encode($media) . "\r\n";
    } else {
        $apiMethod = 'sendVideo';
    }
    
    $body .= "--$boundary--";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot" . BOT_TOKEN . "/" . $apiMethod);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        
        $errorMsg = $userLang == 'my' ? 
            "❌ ဗီဒီယိုဖိုင်ကိုလုပ်ဆောင်ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to process the video file. Please try again later.";
            
        sendMessage($chat_id, $errorMsg);
        return ['ok' => false, 'error' => $error];
    }
    
    curl_close($ch);
    return json_decode($response, true);
}
// =========================================================================
// === BROADCAST & UPDATE SYSTEM ===
// =========================================================================

function broadcastMessage($adminId, $messageToBroadcast, $config, $lang) {
    $data = getData($config['data_file']);
    $users = $data['users'] ?? [];
    $totalUsers = count($users);
    $successCount = 0;
    $failedCount = 0;
    $userLang = getUserLanguage($adminId, $config);
    $strings = $lang[$userLang] ?? $lang['en'];
    
    // Send initial broadcast start message
    $progressMessage = sendMessage($adminId, sprintf($strings['broadcast_start'], $totalUsers));
    $progressMessageId = $progressMessage['result']['message_id'] ?? null;
    
    // Determine message type and prepare parameters
    $messageType = getMessageType($messageToBroadcast);
    $method = '';
    $params = [];
    
    switch ($messageType) {
        case 'text':
            $method = 'sendMessage';
            $params = [
                'text' => $messageToBroadcast['text'],
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true
            ];
            break;
            
        case 'photo':
            $method = 'sendPhoto';
            $photoId = $messageToBroadcast['photo'][0]['file_id'] ?? '';
            $params = [
                'photo' => $photoId,
                'caption' => $messageToBroadcast['caption'] ?? $strings['broadcast_caption'],
                'parse_mode' => 'HTML'
            ];
            break;
            
        case 'video':
            $method = 'sendVideo';
            $videoId = $messageToBroadcast['video']['file_id'] ?? '';
            $params = [
                'video' => $videoId,
                'caption' => $messageToBroadcast['caption'] ?? $strings['broadcast_caption'],
                'parse_mode' => 'HTML'
            ];
            break;
            
        case 'audio':
            $method = 'sendAudio';
            $audioId = $messageToBroadcast['audio']['file_id'] ?? '';
            $params = [
                'audio' => $audioId,
                'caption' => $messageToBroadcast['caption'] ?? $strings['broadcast_caption'],
                'parse_mode' => 'HTML'
            ];
            break;
            
        case 'document':
            $method = 'sendDocument';
            $docId = $messageToBroadcast['document']['file_id'] ?? '';
            $params = [
                'document' => $docId,
                'caption' => $messageToBroadcast['caption'] ?? $strings['broadcast_caption'],
                'parse_mode' => 'HTML'
            ];
            break;
            
        default:
            // Unsupported media type
            editMessageText($adminId, $progressMessageId, $strings['unsupported_media']);
            unset($data['adminStates'][$adminId]);
            saveData($data, $config['data_file']);
            return;
    }
    
    foreach ($users as $index => $user) {
        $userId = $user['userId'];
        
        try {
            // Add chat_id to params
            $userParams = array_merge(['chat_id' => $userId], $params);
            
            // Send the message
            $result = apiRequest($method, $userParams);
            
            if ($result['ok']) {
                $successCount++;
            } else {
                $failedCount++;
                error_log("Failed to send broadcast to user {$userId}: " . json_encode($result));
            }
            
            // Update progress every 10 users or last user
            if ($index % 10 === 0 || $index === $totalUsers - 1) {
                $percent = round(($index + 1) / $totalUsers * 100);
                $progressText = sprintf($strings['broadcast_progress'], $index + 1, $totalUsers, $percent);
                editMessageText($adminId, $progressMessageId, $progressText);
            }
            
            // Small delay to avoid hitting rate limits
            usleep(200000); // 0.2 seconds
        } catch (Exception $e) {
            $failedCount++;
            error_log("Broadcast error for user {$userId}: " . $e->getMessage());
        }
    }
    
    // Send final completion message
    $completionText = sprintf($strings['broadcast_complete'], $successCount, $totalUsers);
    if ($failedCount > 0) {
        $completionText .= "\n\nFailed to send to {$failedCount} users.";
    }
    editMessageText($adminId, $progressMessageId, $completionText);
    
    // Clear admin state
    unset($data['adminStates'][$adminId]);
    saveData($data, $config['data_file']);
}

function getMessageType($message) {
    if (isset($message['text'])) return 'text';
    if (isset($message['photo'])) return 'photo';
    if (isset($message['video'])) return 'video';
    if (isset($message['audio'])) return 'audio';
    if (isset($message['document'])) return 'document';
    return 'unknown';
}

function sendUpdateToUsers($adminId, $updateText, $config, $lang) {
    $data = getData($config['data_file']);
    $users = $data['users'] ?? [];
    $totalUsers = count($users);
    $successCount = 0;
    $userLang = getUserLanguage($adminId, $config);
    $strings = $lang[$userLang] ?? $lang['en'];
    
    foreach ($users as $user) {
        $userId = $user['userId'];
        $userLang = getUserLanguage($userId, $config);
        $userStrings = $lang[$userLang] ?? $lang['en'];
        
        $message = "🔄 *Update Notification*\n\n" . $updateText . "\n\n" . 
                  ($userLang == 'my' ? "ကျေးဇူးပြု၍ဘော့ကိုအသုံးပြုပါ။ /start" : "Please use the bot with /start");
        
        try {
            $result = sendMessage($userId, $message, null, 'Markdown');
            if ($result['ok']) {
                $successCount++;
            }
            usleep(200000); // 0.2 seconds delay
        } catch (Exception $e) {
            error_log("Update notification failed for user {$userId}: " . $e->getMessage());
        }
    }
    
    sendMessage($adminId, $strings['update_sent']);
}

// =========================================================================
// === BOT LOGIC & FEATURE FUNCTIONS ===
// =========================================================================

// --- Middleware & Checks ---
function isMemberOfChannels($user_id, $config) {
    if (empty($config['required_channels'])) return true;
    foreach ($config['required_channels'] as $channel) {
        $response = apiRequest('getChatMember', [
            'chat_id' => $channel,
            'user_id' => $user_id
        ]);
        if (!$response['ok'] || !in_array($response['result']['status'], ['member', 'administrator', 'creator'])) {
            return false;
        }
    }
    return true;
}

function checkCooldown($user_id, $config) {
    $data = getData($config['data_file']);
    $currentTime = time();
    if (isset($data['cooldowns'][$user_id])) {
        $elapsed = $currentTime - $data['cooldowns'][$user_id];
        if ($elapsed < $config['cooldown_time']) {
            return $config['cooldown_time'] - $elapsed;
        }
    }
    return false;
}

function setCooldown($user_id, $config) {
    $data = getData($config['data_file']);
    $data['cooldowns'][$user_id] = time();
    return saveData($data, $config['data_file']);
}

// --- URL Parsers ---
function getUrlType($text) {
    // YouTube pattern
    if (preg_match('/(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}/', $text)) {
        return 'youtube';
    }
    // Spotify pattern
    if (preg_match('/(https?:\/\/)?(www\.)?(open\.spotify\.com|spotify\.com)\/(track|playlist|album)\/([a-zA-Z0-9]+)/', $text)) {
        return 'spotify';
    }
    // TikTok pattern (supports various TikTok URL formats)
    if (preg_match('/(https?:\/\/)?(www\.|vm\.|vt\.)?tiktok\.com\/(@[\w.-]+\/video\/\d+|[\w]+\/video\/\d+|t\/\w+|\w+)/', $text)) {
        return 'tiktok';
    }
    // SoundCloud pattern
    if (preg_match('/(https?:\/\/)?(www\.)?soundcloud\.com\/[a-zA-Z0-9-_]+\/[a-zA-Z0-9-_]+/', $text)) {
        return 'soundcloud';
    }
    // Facebook pattern (supports posts, videos, and reels)
    if (preg_match('/(https?:\/\/)?(www\.)?(facebook\.com|fb\.watch|fb\.com)\/([a-zA-Z0-9.-]+\/)?(share|posts|videos|reel|watch|photo\.php|groups\/[a-zA-Z0-9.]+\/permalink)\/[0-9a-zA-Z\/\.-]+/', $text)) {
        return 'facebook';
    }
    // Instagram pattern (supports posts, reels, and stories)
    if (preg_match('/(https?:\/\/)?(www\.)?instagram\.com\/(p|reel|stories)\/[a-zA-Z0-9-_]+\/?/', $text)) {
        return 'instagram';
    }
    // VK pattern (supports wall posts, videos, and audio)
    if (preg_match('/(https?:\/\/)?(www\.)?vk\.com\/(wall|video|audio)-?\d+_\d+/', $text)) {
        return 'vk';
    }
    // Pinterest pattern
if (preg_match('/(https?:\/\/)?(www\.)?(pinterest\.(com|ru)\/(pin\/\d+|[\w-]+\/[\w-]+\/)|pin\.it\/[\w]+)/', $text)) {
    return 'pinterest';
}
    return null;
}
//Facebook
function downloadFacebookVideo($url) {
    $result = [
        'success' => false,
        'hdlink' => null,
        'sdlink' => null,
        'message' => ''
    ];

    try {
        if (empty($url)) {
            throw new Exception('Please provide the URL');
        }

        $headers = [
            'sec-fetch-user: ?1',
            'sec-ch-ua-mobile: ?0',
            'sec-fetch-site: none',
            'sec-fetch-dest: document',
            'sec-fetch-mode: navigate',
            'cache-control: max-age=0',
            'authority: www.facebook.com',
            'upgrade-insecure-requests: 1',
            'accept-language: en-GB,en;q=0.9,tr-TR;q=0.8,tr;q=0.7,en-US;q=0.6',
            'sec-ch-ua: "Google Chrome";v="89", "Chromium";v="89", ";Not A Brand";v="99"',
            'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.114 Safari/537.36',
            'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.9'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $data = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception('CURL Error: ' . $error);
        }

        $hdLink = getHDLink($data);
        $sdLink = getSDLink($data);

        if (!$hdLink && !$sdLink) {
            throw new Exception('No video links found');
        }

        $result['success'] = true;
        $result['hdlink'] = $hdLink;
        $result['sdlink'] = $sdLink;

    } catch (Exception $e) {
        $result['message'] = $e->getMessage();
    }

    return $result;
}

// Helper functions
function cleanStr($str) {
    $tmpStr = "{\"text\": \"{$str}\"}";
    return json_decode($tmpStr)->text;
}

function getSDLink($curl_content) {
    $regexRateLimit = '/browser_native_sd_url":"([^"]+)"/';
    if (preg_match($regexRateLimit, $curl_content, $match)) {
        return cleanStr($match[1]);
    }
    return false;
}

function getHDLink($curl_content) {
    $regexRateLimit = '/browser_native_hd_url":"([^"]+)"/';
    if (preg_match($regexRateLimit, $curl_content, $match)) {
        return cleanStr($match[1]);
    }
    return false;
}
// In your message handler:

function processTikTokUrl($tiktok_url, $chat_id, $apiEndpoints, $userLang, $message_id = null) {
    global $lang;

    // 1. Initial Setup
    $isBurmese = ($userLang == 'my');
    $processingMsg = $isBurmese ? 
        sprintf($lang['my']['processing'], 'TikTok') : 
        sprintf($lang['en']['processing'], 'TikTok');

    // 2. Send initial processing message
    $processingResponse = sendMessage($chat_id, $processingMsg, null, 'Markdown');
    $processingMsgId = $processingResponse['result']['message_id'] ?? null;

    // 3. Detect content type and set appropriate chat action
    sendChatAction($chat_id, 'upload_photo');

    // 4. Fetch TikTok data
    $apiUrl = "https://www.tikwm.com/api/?url=" . urlencode($tiktok_url);
    $response = @file_get_contents($apiUrl);

    if (!$response) {
        $errorMsg = $isBurmese ? 
            "❌ TikTok ဒေတာရယူရန် မအောင်မြင်ပါ" : 
            "❌ Failed to fetch TikTok data";
        editMessageText($chat_id, $processingMsgId, $errorMsg);
        return;
    }

    $data = json_decode($response, true);
    if (!$data || !isset($data['data'])) {
        $errorMsg = $isBurmese ? 
            "❌ TikTok အချက်အလက်များ မရှိပါ" : 
            "❌ Invalid TikTok data received";
        editMessageText($chat_id, $processingMsgId, $errorMsg);
        return;
    }

    $videoData = $data['data'];

    // 5. Determine media type
    $hasVideo = ($videoData['duration'] > 0 && isset($videoData['play']));
    $hasAudio = isset($videoData['music']);
    $hasPhotos = (!$hasVideo && isset($videoData['images']) && count($videoData['images']) > 0);

    // 6. Prepare download options (Now allows all 3 types)
    $keyboard = [];

    if ($hasAudio) {
        $keyboard[] = [
            'text' => $isBurmese ? '🎵 MP3 (အသံ)' : '🎵 MP3 (Audio)',
            'callback_data' => 'tt_dl:audio:' . base64_encode($tiktok_url)
        ];
    }

    if ($hasVideo) {
        $keyboard[] = [
            'text' => $isBurmese ? '🎬 MP4 (ဗီဒီယို)' : '🎬 MP4 (Video)',
            'callback_data' => 'tt_dl:video:' . base64_encode($tiktok_url)
        ];
    }

    if ($hasPhotos) {
        $keyboard[] = [
            'text' => $isBurmese ? '🖼️ ဓာတ်ပုံများ' : '🖼️ Photos',
            'callback_data' => 'tt_dl:photos:' . base64_encode($tiktok_url)
        ];
    }

    // 7. Format response message
    $contentType = $hasVideo ? ($isBurmese ? 'ဗီဒီယို' : 'Video') : 
                   ($hasPhotos ? ($isBurmese ? 'ဓာတ်ပုံများ' : 'Photos') : 
                   ($isBurmese ? 'အကြောင်းအရာ' : 'Content'));

    $caption = sprintf(
        $isBurmese ? 
        "📌 <b>TikTok %s:</b> %s\n🎤 <b>ဖန်တီးသူ:</b> %s\n\nဒေါင်းလုပ်ဆွဲရန်ဖော်မက်ရွေးပါ:" :
        "📌 <b>TikTok %s:</b> %s\n🎤 <b>Creator:</b> %s\n\nChoose download format:", 
        $contentType,
        htmlspecialchars($videoData['title'] ?? ($isBurmese ? 'ခေါင်းစဥ်မရှိ' : 'No title')), 
        htmlspecialchars($videoData['author']['nickname'] ?? ($isBurmese ? 'အမည်မသိ' : 'Unknown'))
    );

    // 8. Send final response
    apiRequest('editMessageMedia', [
        'chat_id' => $chat_id,
        'message_id' => $processingMsgId,
        'media' => json_encode([
            'type' => 'photo',
            'media' => $videoData['cover'],
            'caption' => $caption,
            'parse_mode' => 'HTML'
        ]),
        'reply_markup' => json_encode([
            'inline_keyboard' => array_chunk($keyboard, 2)
        ])
    ]);
}

function getYouTubeVideoInfo($videoInput) {
    $apiKey = 'AIzaSyB_FVf_L_bGYvBWf2ViXqcOdoXC-Ov7pxo'; // Replace with your key

    // Extract video ID
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoInput, $matches)) {
        $videoId = $matches[1];
    } else {
        $videoId = $videoInput;
    }

    if (!preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
        return ['success' => false, 'error' => 'Invalid video ID'];
    }

    $url = "https://www.googleapis.com/youtube/v3/videos?part=snippet,statistics,contentDetails&id=$videoId&key=$apiKey";
    $response = @file_get_contents($url);
    if (!$response) return ['success' => false, 'error' => 'API fetch failed'];

    $json = json_decode($response, true);
    if (empty($json['items'])) return ['success' => false, 'error' => 'Video not found'];

    $item = $json['items'][0];

    $rawDuration = $item['contentDetails']['duration'] ?? 'PT0S';
    $duration = convertYouTubeDuration($rawDuration);

    return [
        'success' => true,
        'video_id' => $videoId,
        'title' => $item['snippet']['title'] ?? '',
        'author' => $item['snippet']['channelTitle'] ?? '',
        'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? '',
        'views' => $item['statistics']['viewCount'] ?? '0',
        'duration' => $duration
    ];
}

function convertYouTubeDuration($duration) {
    $interval = new DateInterval($duration);
    $time = '';

    if ($interval->h > 0) {
        $time .= $interval->h . ':';
    }

    $time .= str_pad($interval->i, 2, '0', STR_PAD_LEFT) . ':';
    $time .= str_pad($interval->s, 2, '0', STR_PAD_LEFT);

    return $time;
}

// -- YouTube Functions ---
function processYouTubeUrl($youtube_url, $chat_id, $message_id, $apiEndpoints, $userLang) {
    global $lang;
    
    $processingMsg = $userLang == 'my' ? 
        sprintf($lang['my']['processing'], 'YouTube') :
        sprintf($lang['en']['processing'], 'YouTube');

    sendChatAction($chat_id, 'upload_photo');

    // Get video info
    $infoData = getYouTubeVideoInfo($youtube_url);

    if (!$infoData || !$infoData['success']) {
        $errorMsg = $userLang == 'my' ? 
            "❌ YouTube ဗီဒီယိုအချက်အလက်များကိုရယူ၍မရပါ။" :
            "❌ YouTube video information could not be retrieved.";
        sendMessage($chat_id, $errorMsg);
        return;
    }

    $videoId = $infoData['video_id'];

    // Get thumbnail
    $thumbnailUrl = "https://i.ytimg.com/vi/$videoId/maxresdefault.jpg";
    if (!@getimagesize($thumbnailUrl)) {
        $thumbnailUrl = "https://i.ytimg.com/vi/$videoId/hqdefault.jpg";
    }

    // Selection keyboard
    $keyboard = [
        [
            ['text' => '🎵 MP3 (Audio)', 'callback_data' => 'yt_dl:audio:' . $videoId],
            ['text' => '🎬 MP4 (Video)', 'callback_data' => 'yt_dl:video:' . $videoId]
        ]
    ];

    // Send initial processing message
    $processingMsg = sendMessage($chat_id, $processingMsg, null, 'Markdown');
    deleteMessage($chat_id, $message_id);
    $messag_id = $processingMsg['result']['message_id'] ?? null;

    if ($messag_id) {
$caption = sprintf(
    $userLang == 'my' ? 
    "🎬 <b>ခေါင်းစဉ်:</b> %s\n🎤 <b>တေးရေး:</b> %s\n⏱ <b>အချိန်:</b> %s\n👁 <b>ကြည့်ရှုမှု:</b> %s\n\nဒေါင်းလုပ်ဆွဲရန်ဖော်မက်ရွေးပါ:" :
    "🎬 <b>Title:</b> %s\n🎤 <b>Channel:</b> %s\n⏱ <b>Duration:</b> %s\n👁 <b>Views:</b> %s\n\nChoose download format:",
    htmlspecialchars($infoData['title'] ?? 'Unknown'),
    htmlspecialchars($infoData['author'] ?? 'Unknown'),
    htmlspecialchars($infoData['duration'] ?? '00:00'),
    number_format($infoData['views'])
);

        apiRequest('editMessageMedia', [
            'chat_id' => $chat_id,
            'message_id' => $messag_id,
            'media' => json_encode([
                'type' => 'photo',
                'media' => $thumbnailUrl,
                'caption' => $caption,
                'parse_mode' => 'HTML'
            ]),
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard])
        ]);
    }
}

// Add this to your callback handler (handleCallbackQuery function)

function extractSpotifyId($url) {
    // Spotify URL patterns
    $patterns = [
        '/spotify:track:([a-zA-Z0-9]+)/',                  // Spotify URI
        '/open\.spotify\.com\/track\/([a-zA-Z0-9]+)/',      // Standard web URL
        '/spotify\.com\/track\/([a-zA-Z0-9]+)/',            // Short URL
        '/https?:\/\/spoti\.fi\/([a-zA-Z0-9]+)/',          // Spotify short link
        '/\b([a-zA-Z0-9]{22})\b/'                          // Raw ID (22 characters)
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1]; // Return the first captured group (the ID)
        }
    }

    return null; // Return null if no ID found
}
function searchYouTube($query, $apiEndpoints) {
    $searchUrl = $apiEndpoints['Youtube'] . urlencode($query);
    $response = @file_get_contents($searchUrl);
    if (!$response) {
        error_log("YouTube search failed for query: $query");
        return [];
    }
    
    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error in YouTube search: " . json_last_error_msg());
        return [];
    }
    
    return is_array($data) ? $data : [];
}
function downloadFileWithProgress($url, $destination, $progressCallback = null) {
    $ch = curl_init($url);
    $fp = fopen($destination, 'w+');
    
    curl_setopt($ch, CURLOPT_FILE, $fp);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_NOPROGRESS, false);
    
    if ($progressCallback) {
        curl_setopt($ch, CURLOPT_PROGRESSFUNCTION, function($resource, $download_size, $downloaded, $upload_size, $uploaded) use ($progressCallback) {
            if ($download_size > 0) {
                $progress = round(($downloaded / $download_size) * 100);
                $progressCallback($progress);
            }
        });
    }
    
    $result = curl_exec($ch);
    curl_close($ch);
    fclose($fp);
    
    return $result && file_exists($destination);
}

function download_spotify_track($url, $options = []) {
    $default_options = [
        'timeout' => 30,
        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        'storage_path' => sys_get_temp_dir()
    ];
    
    $options = array_merge($default_options, $options);
    $nonce_file = $options['storage_path'] . '/spotify_nonce.json';
    
    // Validate URL
    if (!preg_match('/^https?:\/\/open\.spotify\.com\/(track|album|playlist|artist)\/[a-zA-Z0-9]+(\?.*)?$/', $url)) {
        return ['success' => false, 'error' => 'INVALID_URL', 'message' => 'Please provide a valid Spotify URL'];
    }
    
    // Get nonce
    $nonce = get_cached_nonce($nonce_file, $options);
    if (!$nonce) {
        return ['success' => false, 'error' => 'NONCE_FAILED', 'message' => 'Failed to initialize download service'];
    }
    
    // Make API request
    $response = make_spotify_api_request($url, $nonce, $options);
    
    if ($response['success'] && isset($response['data']['medias'][0]['url'])) {
        return [
            'success' => true,
            'data' => [
                'download_url' => $response['data']['medias'][0]['url'],
                'title' => $response['data']['title'] ?? 'Unknown',
                'artist' => $response['data']['author'] ?? 'Unknown',
                'duration' => $response['data']['duration'] ?? 'Unknown',
                'thumbnail' => $response['data']['thumbnail'] ?? null,
                'formats' => $response['data']['medias'] ?? []
            ]
        ];
    } else {
        // Try to refresh nonce and retry once
        $new_nonce = fetch_new_nonce($options);
        if ($new_nonce) {
            cache_nonce($nonce_file, $new_nonce);
            $response = make_spotify_api_request($url, $new_nonce, $options);
            
            if ($response['success'] && isset($response['data']['medias'][0]['url'])) {
                return [
                    'success' => true,
                    'data' => [
                        'download_url' => $response['data']['medias'][0]['url'],
                        'title' => $response['data']['title'] ?? 'Unknown',
                        'artist' => $response['data']['author'] ?? 'Unknown',
                        'duration' => $response['data']['duration'] ?? 'Unknown',
                        'thumbnail' => $response['data']['thumbnail'] ?? null,
                        'formats' => $response['data']['medias'] ?? []
                    ]
                ];
            }
        }
        
        return ['success' => false, 'error' => 'DOWNLOAD_FAILED', 'message' => 'Failed to download track'];
    }
}

function get_cached_nonce($nonce_file, $options) {
    // Check cached nonce
    if (file_exists($nonce_file)) {
        $data = json_decode(file_get_contents($nonce_file), true);
        if ($data && isset($data['nonce']) && (time() - $data['timestamp']) < 3600) {
            return $data['nonce'];
        }
    }
    
    // Fetch new nonce
    return fetch_new_nonce($options);
}

function fetch_new_nonce($options) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://spotify.downloaderize.com',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_USERAGENT => $options['user_agent'],
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && preg_match('/"nonce":"([a-f0-9]+)"/', $html, $match)) {
        return $match[1];
    }
    
    return null;
}

function cache_nonce($nonce_file, $nonce) {
    $data = [
        'nonce' => $nonce,
        'timestamp' => time()
    ];
    file_put_contents($nonce_file, json_encode($data));
}

function make_spotify_api_request($url, $nonce, $options) {
    $postData = http_build_query([
        'action' => 'spotify_downloader_get_info',
        'url' => $url,
        'nonce' => $nonce
    ]);
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://spotify.downloaderize.com/wp-admin/admin-ajax.php',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $options['timeout'],
        CURLOPT_HTTPHEADER => [
            'Accept: application/json, text/javascript, */*; q=0.01',
            'Content-Type: application/x-www-form-urlencoded',
            'User-Agent: ' . $options['user_agent']
        ],
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return [
            'success' => $data['success'] ?? false,
            'data' => $data['data'] ?? null
        ];
    }
    
    return ['success' => false];
}

// Usage example:
// $result = download_spotify_track('https://open.spotify.com/track/your_track_id');
// if ($result['success']) {
//     echo "Download URL: " . $result['data']['download_url'];
// } else {
//     echo "Error: " . $result['message'];
// }
function getTrackIdFromSpotifyUrl($spotifyUrl) {
    $patterns = [
        '/spotify:track:([a-zA-Z0-9]+)/',
        '/open\.spotify\.com\/track\/([a-zA-Z0-9]+)/',
        '/spotify\.com\/track\/([a-zA-Z0-9]+)/'
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $spotifyUrl, $matches)) {
            return $matches[1];
        }
    }
    return null;
}
// --- Spotify Functions ---
function processSpotifyUrl($spotify_url, $chat_id, $message_id, $apiEndpoints, $userLang) {
    global $lang;
    
    $processingMsg = $userLang == 'my' ? 
        "⚙️ Spotify လင့်ခ်ကိုလုပ်ဆောင်နေပါတယ်..." :
        "⚙️ Processing your Spotify link...";
        
    sendChatAction($chat_id, 'upload_audio');
   // $apiUrl = $apiEndpoints['spotify_api'] . 'down?url=' . urlencode($spotify_url);
   $apiUrl = 'https://zawmyo123.serv00.net/api/spotify.php?url='.urlencode($spotify_url);
    $response = @file_get_contents($apiUrl);
// $data_duration = download_spotify_track($spotify_url)['data']['duration'];

    $data = json_decode($response, true);
    
    if (!$data || empty($data['download_url'])) {
        $errorMsg = $userLang == 'my' ? 
            "❌ Spotify ကသီချင်းဒေါင်းလုပ်ဆွဲရန်မအောင်မြင်ပါ။ လင့်ခ်မှားနေခြင်းသို့မဟုတ်ဝန်ဆောင်မှုမရနိုင်ပါ။" :
            "❌ Failed to download song from Spotify. The link might be invalid or the service is down.";
        sendMessage($chat_id, $errorMsg);
        return;
    }
    

        $trackId = extractSpotifyId($spotify_url);
        // In your processSpotifyUrl function, modify the keyboard:
$keyboard = [
    [
        ['text' => $userLang == 'my' ? "📝 သီချင်းစာသားများကြည့်ရှုရန်" : "📝 Show Lyrics", 
         'web_app' => ['url' => 'https://zorouchiha.serv00.net/bot/lyrics.html?trackId=' . $trackId]]
    ],
    [
        ['text' => "💐 Join Our Channel", 'url' => "https://t.me/Yagami_xlight"]
    ]
];
    // Use the new sendAudioStream function
  $validated_duration = validateAudioDuration($data['duration_ms']);
    $result = sendAudioStream(
        $chat_id,
      $data['download_url'],
        $data['song_name'] ?? ($userLang == 'my' ? 'မသိသောသီချင်း' : 'Unknown Title'),
               isset($validated_duration) ? floor($validated_duration / 1000) : 0,
    $data['img'] ?? '',
        $data['artist'] ?? ($userLang == 'my' ? 'မသိသောအဆိုရှင်' : 'Unknown Artist'),
      $userLang,
      $keyboard );
    $messag_id = $processingMsg['result']['message_id'] ?? null;
            deleteMessage($chat_id, $message_id);
    if (!$result['ok']) {
        error_log("Failed to send audio: " . json_encode($result));
        $errorMsg = $userLang == 'my' ? 
            "❌ သီချင်းပို့ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to send audio. Please try again later.";
        sendMessage($chat_id, $errorMsg);
    }
}

function processCobaltUrl($url, $chat_id, $userLang, $message_id = null) {
    global $lang;

    // Define the maximum file size in bytes (e.g., 50MB for Telegram Bot API)
    define('MAX_FILE_SIZE_BYTES', 50 * 1024 * 1024);

    $processingMsg = sendMessage($chat_id, $lang['processing'][$userLang]);

    try {
        // Step 1: Call Cobalt API
        $apiUrl = 'https://cobalt.ashlynn.workers.dev/download?url=' . urlencode($url);
        $response = file_get_contents($apiUrl);
        if ($response === false) {
            throw new Exception($lang['api_error_fetch'][$userLang]);
        }
        
        $result = json_decode($response, true);

        if (!$result || empty($result['success']) || empty($result['result']['url'])) {
            throw new Exception($lang['api_error_parse'][$userLang]);
        }

        $downloadUrl = $result['result']['url'];
        $filename = $result['result']['filename'] ?? ('video_' . time() . '.mp4');

        // --- FIX 1: Check File Size Before Downloading ---
        // Use a HEAD request to get the 'Content-Length' header without downloading the body.
        $headers = get_headers($downloadUrl, 1);
        $fileSize = isset($headers['Content-Length']) ? (int)$headers['Content-Length'] : 0;

        if ($fileSize > MAX_FILE_SIZE_BYTES) {
            // If the file is too large, send the direct download link to the user instead.
            $tooLargeMessage = $lang['file_too_large'][$userLang] . "\n\n" . $downloadUrl;
            sendMessage($chat_id, $tooLargeMessage);
            deleteMessage($chat_id, $processingMsg['result']['message_id']);
            return; // Stop execution
        }

        // Step 2: Setup video sending parameters
        $videoParams = [
            'chat_id' => $chat_id,
            'caption' => $filename,
            'parse_mode' => 'HTML',
            'supports_streaming' => true
        ];

        // Step 3: Try sending with direct URL first (this is efficient)
        $videoParams['video'] = $downloadUrl;
        $result = apiRequest('sendVideo', $videoParams);

        // Step 4: Fallback to download-and-upload if direct URL fails
        if (!$result || !$result['ok']) {

            // --- FIX 2: Stream Download to File (Low Memory Usage) ---
            $tempFile = tempnam(sys_get_temp_dir(), 'dl_') . '.mp4';
            $fp = fopen($tempFile, 'wb');
            
            $ch = curl_init($downloadUrl);
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3600); // Set a long timeout for download
            curl_exec($ch);

            if (curl_errno($ch)) {
                fclose($fp);
                unlink($tempFile);
                throw new Exception($lang['download_failed'][$userLang] . ': ' . curl_error($ch));
            }

            curl_close($ch);
            fclose($fp);

            $videoParams['video'] = new CURLFile($tempFile, 'video/mp4', $filename);
            $result = apiRequest('sendVideo', $videoParams);
            
            // Clean up the temporary file
            unlink($tempFile);

            if (!$result || !$result['ok']) {
                throw new Exception($lang['send_failed'][$userLang]);
            }
        }

        // Clean up the "processing..." message on success
        deleteMessage($chat_id, $processingMsg['result']['message_id']);

    } catch (Exception $e) {
        // Clean up the "processing..." message on error
        if (!empty($processingMsg['result']['message_id'])) {
            deleteMessage($chat_id, $processingMsg['result']['message_id']);
        }

        // Send a detailed error message
        sendMessage(
            $chat_id,
            $lang['download_error'][$userLang] . "\nError: " . $e->getMessage()
        );

        error_log("Cobalt processing error: " . $e->getMessage());
    }
}

function resolveYouTubeRedirect($url) {
    // Check if it's a YouTube redirector URL
    if (strpos($url, 'redirector.googlevideo.com') === false) {
        return $url; // Not a redirect URL, return as-is
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HEADER => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
    ]);
    
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return ['error' => $error];
    }
    
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    
    return $finalUrl;
}


function processFacebookUrl($url, $chat_id, $userLang, $message_id = null) {
    global $lang;
    
    // Define the maximum file size in bytes (50MB for Telegram Bot API)
    define('MAX_FILE_SIZE_BYTES', 50 * 1024 * 1024);
    
    $processingMsg = sendMessage($chat_id, $userLang == 'my' ? 
        "⚙️ Facebook ဗီဒီယိုလုပ်ဆောင်နေပါသည်..." : 
        "⚙️ Processing Facebook video...");
    
    try {
        // Step 1: Call Facebook download API
        $result = downloadFacebookVideo($url);
        
        if (!$result['success'] || empty($result['hdlink'])) {
            throw new Exception($userLang == 'my' ? 
                "❌ Facebook ဗီဒီယိုရယူ၍မရပါ" : 
                "❌ Could not retrieve Facebook video");
        }
        
        $downloadUrl = $result['hdlink'];
        $filename = 'fb_video_' . time() . '.mp4';
        
        // Step 2: Check file size before downloading
        $headers = get_headers($downloadUrl, 1);
        $fileSize = isset($headers['Content-Length']) ? (int)$headers['Content-Length'] : 0;
        
        if ($fileSize > MAX_FILE_SIZE_BYTES) {
            // If file is too large, send the direct download link
            $tooLargeMsg = $userLang == 'my' ? 
                "❌ ဗီဒီယိုဖိုင်အရွယ်အစားကြီးနေပါသည် (50MB ထက်ကျော်လွန်နေပါသည်)\n\nအောက်ပါလင့်ခ်မှတိုက်ရိုက်ဒေါင်းလုပ်ဆွဲနိုင်ပါသည်:\n{$downloadUrl}" : 
                "❌ Video file is too large (exceeds 50MB)\n\nYou can download it directly from this link:\n{$downloadUrl}";
            
            sendMessage($chat_id, $tooLargeMsg);
            deleteMessage($chat_id, $processingMsg['result']['message_id']);
            return;
        }
        
        // Step 3: Prepare to send the video
        $caption = $userLang == 'my' ? 
            "🎬 [Music Bot](https://t.me/khinXZaw_musicbot) မှ Facebook ဗီဒီယိုဒေါင်းလုပ်ဆွဲပြီး | 🔧 Powered by @ItachiXCoder" : 
            "🎬 Facebook video downloaded via [Music Bot](https://t.me/khinXZaw_musicbot) | 🔧 Powered by @ItachiXCoder";
        
        $keyboard = [
            [['text' => $userLang == 'my' ? "💐 ကျွန်ုပ်တို့၏ချန်နယ်" : "💐 Join Our Channel", 
              'url' => "https://t.me/Yagami_xlight"]]
        ];
        
        // Step 4: Try sending with direct URL first
        $videoParams = [
            'chat_id' => $chat_id,
            'video' => $downloadUrl,
            'caption' => $caption,
            'parse_mode' => 'Markdown',
            'supports_streaming' => true,
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard])
        ];
        
        $result = apiRequest('sendVideo', $videoParams);
        
        // Step 5: If direct URL fails, download and upload
        if (!$result['ok']) {
            // Update status
            $downloadingMsg = $userLang == 'my' ? 
                "📥 ဗီဒီယိုဒေါင်းလုပ်ဆွဲနေပါသည်..." : 
                "📥 Downloading video...";
            editMessageText($chat_id, $processingMsg['result']['message_id'], $downloadingMsg);
            
            // Download to temp file
            $tempFile = tempnam(sys_get_temp_dir(), 'fb_vid') . '.mp4';
            $fp = fopen($tempFile, 'w+');
            
            $ch = curl_init($downloadUrl);
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 300);
            curl_exec($ch);
            
            if (curl_errno($ch)) {
                throw new Exception($userLang == 'my' ? 
                    "ဒေါင်းလုပ်ဆွဲရာတွင်အမှားတစ်ခုဖြစ်နေပါသည်" : 
                    "Download error: " . curl_error($ch));
            }
            
            curl_close($ch);
            fclose($fp);
            
            // Send upload status
            $uploadingMsg = $userLang == 'my' ? 
                "📤 ဗီဒီယိုတင်နေပါသည်..." : 
                "📤 Uploading video...";
            editMessageText($chat_id, $processingMsg['result']['message_id'], $uploadingMsg);
            
            // Send as document if video sending fails
            $videoParams['video'] = new CURLFile($tempFile, 'video/mp4', $filename);
            $result = apiRequest('sendVideo', $videoParams);
            
            if (!$result['ok']) {
                // Fallback to document
                $result = apiRequest('sendDocument', [
                    'chat_id' => $chat_id,
                    'document' => new CURLFile($tempFile, 'video/mp4', $filename),
                    'caption' => $caption,
                    'parse_mode' => 'Markdown',
                    'reply_markup' => json_encode(['inline_keyboard' => $keyboard])
                ]);
            }
            
            // Clean up
            unlink($tempFile);
        }
        
        // Clean up processing message
        deleteMessage($chat_id, $processingMsg['result']['message_id']);
        
    } catch (Exception $e) {
        // Clean up processing message
        if (isset($processingMsg['result']['message_id'])) {
            deleteMessage($chat_id, $processingMsg['result']['message_id']);
        }
        
        $errorMsg = $userLang == 'my' ? 
            "❌ Facebook ဗီဒီယိုလုပ်ဆောင်ရာတွင်အမှားတစ်ခုဖြစ်နေပါသည်: " . $e->getMessage() : 
            "❌ Error processing Facebook video: " . $e->getMessage();
        
        sendMessage($chat_id, $errorMsg);
        error_log("Facebook video processing error: " . $e->getMessage());
    }
}

function validateAudioDuration($duration) {
    // If already in correct milliseconds (0-24 hours)
    if (is_numeric($duration) && $duration >= 0 && $duration <= 86400000) {
        return (int)$duration;
    }

    // Handle HH:MM:SS format
    if (preg_match('/^(\d+):(\d{2}):(\d{2})$/', $duration, $matches)) {
        $hours = (int)$matches[1];
        $minutes = (int)$matches[2];
        $seconds = (int)$matches[3];
        $total_ms = ($hours * 3600 + $minutes * 60 + $seconds) * 1000;
        
        // Ensure duration is within Telegram's limits (0-24 hours)
        return min(max($total_ms, 0), 86400000);
    }

    // Handle MM:SS format
    if (preg_match('/^(\d+):(\d{2})$/', $duration, $matches)) {
        $minutes = (int)$matches[1];
        $seconds = (int)$matches[2];
        $total_ms = ($minutes * 60 + $seconds) * 1000;
        return min(max($total_ms, 0), 86400000);
    }

    // Handle raw seconds
    if (is_numeric($duration) && $duration < 86400) {
        return min(max($duration * 1000, 0), 86400000);
    }

    // Default fallback (0 if invalid)
    return 0;
}

// Usage in your audio sending code:


function searchSpotify($query, $apiEndpoints) {
    $url = $apiEndpoints['spotify_api'] . 'search?q=' . urlencode($query);
    $response = @file_get_contents($url);
    
    if ($response === false) {
        error_log("Failed to fetch Spotify search results for: $query");
        return [];
    }
    
    $data = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("JSON decode error in Spotify search: " . json_last_error_msg());
        return [];
    }
    
    return ($data && isset($data['tracks']) && is_array($data['tracks'])) ? $data['tracks'] : [];
}

// =========================================================================
// === MAIN UPDATE HANDLERS ===
// =========================================================================

function handleUpdate($update, $config, $apiEndpoints, $lang) {
    // Clean up expired search results
    autoDeleteSearchResults($config);

    if (isset($update['message'])) {
        handleTextMessage($update['message'], $config, $apiEndpoints, $lang);
    } elseif (isset($update['callback_query'])) {
        handleCallbackQuery($update['callback_query'], $config, $apiEndpoints, $lang);
    }
}
    function mb_trim($string) {
    return preg_replace('/^\s+|\s+$/u', '', $string);
}
function handleTextMessage($message, $config, $apiEndpoints, $lang) {
    $chat_id = $message['chat']['id'];
    $user_id = $message['from']['id'];
$text = mb_trim($message['text'] ?? '');

    // Save user info
    saveUser($user_id, $message['from']['username'] ?? '', $message['from']['first_name'] ?? '', $message['from']['last_name'] ?? '', $config);

    // Get user language
    $userLang = getUserLanguage($user_id, $config);
    $strings = $lang[$userLang] ?? $lang['en'];


     
     if (!isMemberOfChannels($user_id, $config)) {
        $channelsText = "";
        foreach ($config['required_channels'] as $ch) {
            $channelsText .= "\n➡️ " . $ch;
        }
        $messageText = sprintf($strings['restricted'], $channelsText);
        
        sendMessage($chat_id,
            $messageText,
            [[['text' => "✅ " . ($userLang == 'my' ? "အတည်ပြုမည်" : "Verify Membership"), 'callback_data' => 'verify_join']]],
            'HTML'
        );
        return;
    }
    // In your message handler:

    // Check for admin commands first
    if ($user_id == ADMIN_ID) {
        $data = getData($config['data_file']);
        
        // Handle broadcast initiation
        if ($text === '/broadcast') {
            $data['adminStates'][$user_id] = ['action' => 'awaiting_broadcast'];
            saveData($data, $config['data_file']);
            sendMessage($chat_id, $strings['broadcast_input']);
            return;
        }
        
        // Handle update notification initiation
        if ($text === '/update') {
            $data['adminStates'][$user_id] = ['action' => 'awaiting_update'];
            saveData($data, $config['data_file']);
            sendMessage($chat_id, $strings['update_input']);
            return;
        }
        
        // Handle admin help
        if ($text === '/admin') {
            sendMessage($chat_id, $strings['admin_help'], null, 'Markdown');
            return;
        }
        
        // Check if admin is in a special state
        if (isset($data['adminStates'][$user_id])) {
            $adminState = $data['adminStates'][$user_id];
            
            // Handle broadcast message received
            if ($adminState['action'] === 'awaiting_broadcast') {
                $totalUsers = count($data['users'] ?? []);
                
                // Prepare confirmation message based on message type
                $messagePreview = '';
                if (isset($message['text'])) {
                    $messagePreview = substr($message['text'], 0, 200) . (strlen($message['text']) > 200 ? "..." : "");
                } elseif (isset($message['caption'])) {
                    $messagePreview = substr($message['caption'], 0, 200) . (strlen($message['caption']) > 200 ? "..." : "");
                } else {
                    $messageType = getMessageType($message);
                    $messagePreview = "[" . ucfirst($messageType) . " message]";
                }
                
                $confirmText = sprintf($strings['broadcast_confirm'], $totalUsers, $messagePreview);
                
                $keyboard = [
                    [
                        ['text' => "✅ " . ($userLang == 'my' ? "ထုတ်လွှင့်မည်" : "Broadcast"), 'callback_data' => 'confirm_broadcast'],
                        ['text' => "❌ " . ($userLang == 'my' ? "မထုတ်လွှင့်တော့ပါ" : "Cancel"), 'callback_data' => 'cancel_broadcast']
                    ]
                ];
                
                // Store the message to broadcast in admin state
                $data['adminStates'][$user_id] = [
                    'action' => 'confirm_broadcast',
                    'message_to_broadcast' => $message
                ];
                saveData($data, $config['data_file']);
                
                sendMessage($chat_id, $confirmText, $keyboard);
                return;
            }
            
            // Handle update message received
            if ($adminState['action'] === 'awaiting_update') {
                $totalUsers = count($data['users'] ?? []);
                $confirmText = "✍️ " . ($userLang == 'my' ? 
                    "ဤအပ်ဒိတ်စာကိုအသုံးပြုသူ {$totalUsers} ဦးထံပို့မည်:\n\n{$text}\n\nသေချာပါသလား?" : 
                    "Send this update to {$totalUsers} users:\n\n{$text}\n\nAre you sure?");
                
                $keyboard = [
                    [
                        ['text' => "✅ " . ($userLang == 'my' ? "ပို့မည်" : "Send"), 'callback_data' => 'confirm_update'],
                        ['text' => "❌ " . ($userLang == 'my' ? "မပို့တော့ပါ" : "Cancel"), 'callback_data' => 'cancel_update']
                    ]
                ];
                
                // Store the update text in admin state
                $data['adminStates'][$user_id] = [
                    'action' => 'confirm_update',
                    'update_text' => $text
                ];
                saveData($data, $config['data_file']);
                
                sendMessage($chat_id, $confirmText, $keyboard);
                return;
            }
        }
    }
    
    // Command Handling
    if (strpos($text, '/start') === 0) {
        // Check if user already has a language set
        $data = getData($config['data_file']);
        if (!isset($data['userLangs'][$user_id])) {
            // Show language selection
            $chooseLangText = $strings['choose_lang'];
            $keyboard = [
                [
                    ['text' => "🇬🇧 English", 'callback_data' => 'setlang_en'],
                    ['text' => "🇲🇲 မြန်မာ", 'callback_data' => 'setlang_my']
                ]
            ];
            sendMessage($chat_id, $chooseLangText, $keyboard);
            return;
        }
        
        // User already has language set, show welcome message
        sendMessage($chat_id, $strings['welcome'], null, 'Markdown');
        return;
    }

    if (strpos($text, '/stats') === 0 && $user_id == ADMIN_ID) {
        $data = getData($config['data_file']);
        $userCount = count($data['users']);
        $statsMessage = sprintf($strings['stats'], $userCount);
        sendMessage($chat_id, $statsMessage, null, 'Markdown');
        return;
    }
    
    if (strpos($text, '/language') === 0) {
        $chooseLangText = $strings['choose_lang'];
        $keyboard = [
            [
                ['text' => "🇬🇧 English", 'callback_data' => 'setlang_en'],
                ['text' => "🇲🇲 မြန်မာ", 'callback_data' => 'setlang_my']
            ]
        ];
        sendMessage($chat_id, $chooseLangText, $keyboard);
        return;
    }

    // Cooldown Check
    $cooldownRemaining = checkCooldown($user_id, $config);
    if ($cooldownRemaining !== false) {
        $cooldownMsg = sprintf($strings['cooldown'], $cooldownRemaining);
        sendMessage($chat_id, $cooldownMsg);
        return;
    }

    // URL Handling
$urlType = getUrlType($text);
if ($urlType) {
    $processingMsg = sendMessage($chat_id, sprintf($strings['processing'], $urlType), null, 'Markdown');
    setCooldown($user_id, $config);
    
    if ($urlType === 'youtube') {
        processYouTubeUrl($text, $chat_id, $message_id, $apiEndpoints, $userLang);
    } elseif ($urlType === 'spotify') {
        processSpotifyUrl($text, $chat_id, $message_id, $apiEndpoints, $userLang);
    } elseif ($urlType === 'tiktok') {
        processTikTokUrl($text, $chat_id, $apiEndpoints, $userLang);
        } elseif (in_array($urlType, ['vk', 'pinterest', 'instagram'])) {
        processCobaltUrl($text, $chat_id, $userLang);
    } elseif ($urlType === 'facebook'){
    // Example usage in your bot's command handleri
      processFacebookUrl($text, $chat_id, $userLang);
    
    }
    
    
    if (isset($processingMsg['result']['message_id'])) {
        deleteMessage($chat_id, $processingMsg['result']['message_id']);
    }
}
    // Search Handling
    else {
        $searchPrompt = sprintf($strings['search_prompt'], htmlspecialchars($text));
        file_put_contents("sessions/search_$chat_id.txt", $text);
        sendMessage($chat_id,
            $searchPrompt,
            [
                [['text' => '🎵 ' . ($userLang == 'my' ? 'Spotify တွင်ရှာမည်' : 'Search on Spotify'), 'callback_data' => 'search_sp']],
                [['text' => '🎬 ' . ($userLang == 'my' ? 'YouTube တွင်ရှာမည်' : 'Search on YouTube'), 'callback_data' => 'search_yt']]
            ]
        );
    }
}

function handleCallbackQuery($callback, $config, $apiEndpoints, $lang) {
    $callback_id = $callback['id'];
    $user_id = $callback['from']['id'];
    $chat_id = $callback['message']['chat']['id'];
    $message_id = $callback['message']['message_id'];
    $data_parts = explode('|', $callback['data'], 2);
    $action = $data_parts[0];
    $query = file_get_contents("sessions/search_$chat_id.txt");//$data_parts[1] ?? '';

    // Get user language
    $userLang = getUserLanguage($user_id, $config);
    $strings = $lang[$userLang] ?? $lang['en'];

    // Update last activity for user state
    $data = getData($config['data_file']);
    if (isset($data['userStates'][$user_id])) {
        $data['userStates'][$user_id]['lastActivity'] = date('Y-m-d H:i:s');
        saveData($data, $config['data_file']);
    }

    // Admin broadcast handling
    if ($user_id == ADMIN_ID) {
        // Handle broadcast confirmation
        // Handle broadcast confirmation
        if ($action === 'confirm_broadcast') {
            $adminState = $data['adminStates'][$user_id] ?? null;
            if ($adminState && $adminState['action'] === 'confirm_broadcast') {
                answerCallbackQuery($callback_id, $strings['broadcast_start']);
                editMessageText($chat_id, $message_id, $strings['broadcast_start']);
                
                // Start broadcasting in background
                broadcastMessage($user_id, $adminState['message_to_broadcast'], $config, $lang);
                return;
            }
        }
        
        // [Rest of the callback handling remains the same...]
    
        
        // Handle broadcast cancellation
        if ($action === 'cancel_broadcast') {
            unset($data['adminStates'][$user_id]);
            saveData($data, $config['data_file']);
            answerCallbackQuery($callback_id, $strings['broadcast_canceled'], true);
            editMessageText($chat_id, $message_id, $strings['broadcast_canceled']);
            return;
        }
        
        // Handle update confirmation
        if ($action === 'confirm_update') {
            $adminState = $data['adminStates'][$user_id] ?? null;
            if ($adminState && $adminState['action'] === 'confirm_update') {
                answerCallbackQuery($callback_id, $strings['update_sent']);
                editMessageText($chat_id, $message_id, $strings['update_sent']);
                
                // Send update to all users
                sendUpdateToUsers($user_id, $adminState['update_text'], $config, $lang);
                
                unset($data['adminStates'][$user_id]);
                saveData($data, $config['data_file']);
                return;
            }
        }
        
        // Handle update cancellation
        if ($action === 'cancel_update') {
            unset($data['adminStates'][$user_id]);
            saveData($data, $config['data_file']);
            answerCallbackQuery($callback_id, $strings['broadcast_canceled'], true);
            editMessageText($chat_id, $message_id, $strings['broadcast_canceled']);
            return;
        }
    }

    // Language selection handler
    if (strpos($action, 'setlang_') === 0) {
        $langCode = substr($action, 8);
        if (isset($lang[$langCode])) {
            setUserLanguage($user_id, $langCode, $config);
            $welcomeMsg = $lang[$langCode]['welcome'];
            editMessageText($chat_id, $message_id, $welcomeMsg, null, 'Markdown');
            answerCallbackQuery($callback_id, "✅ Language set to " . ($langCode == 'my' ? "မြန်မာ" : "English"));
        } else {
            answerCallbackQuery($callback_id, "Invalid language selection.", true);
        }
        return;
    }

    // Verify membership again on callback
    if ($action === 'verify_join') {
        if (isMemberOfChannels($user_id, $config)) {
            answerCallbackQuery($callback_id, $strings['verify_success'], true);
            editMessageText($chat_id, $message_id, $userLang == 'my' ? 
                "🎉 ကျေးဇူးတင်ပါသည်! ဘော့ကိုအသုံးပြုနိုင်ပါပြီ။ /start ကိုနှိပ်ပြီးရွေးချယ်မှုများကိုကြည့်ပါ။" :
                "🎉 Thank you for joining! You can now use the bot. Send /start to see options.");
        } else {
            answerCallbackQuery($callback_id, $strings['verify_fail'], true);
        }
        return;
    }
    
    // Cooldown Check
    $cooldownRemaining = checkCooldown($user_id, $config);
    if ($cooldownRemaining !== false) {
        $cooldownMsg = sprintf($strings['cooldown'], $cooldownRemaining);
        answerCallbackQuery($callback_id, $cooldownMsg, true);
        return;
    }

    // YouTube Search
    if ($action === 'search_yt') {
        $searchingText = $userLang == 'my' ? "YouTube တွင်ရှာနေပါသည်..." : "Searching YouTube...";
        answerCallbackQuery($callback_id, $searchingText);
        $results = searchYouTube($query, $apiEndpoints);
        
        if (!empty($results)) {
            $data = getData($config['data_file']);
            $data['userStates'][$user_id] = [
                'ytSearchResults' => $results,
                'currentPage' => 0,
                'query' => $query,
                'lastActivity' => date('Y-m-d H:i:s')
            ];
            saveData($data, $config['data_file']);

            $video = $results[0];
            $totalResults = count($results);
            $currentPage = 0;

            // Extract video ID for thumbnail
            preg_match('/(?:v=|\/)([\w-]{11})/', $video['url'], $matches);
            $videoId = $matches[1] ?? '';
            $imageUrl = "https://i.ytimg.com/vi/$videoId/hqdefault.jpg";

            $messageText = sprintf($strings['yt_result'], 
                htmlspecialchars($video['title'] ?? ($userLang == 'my' ? 'မသိသောခေါင်းစဉ်' : 'Unknown')),
                htmlspecialchars($video['author'] ?? ($userLang == 'my' ? 'မသိသောတေးရေး' : 'Unknown')),
                $imageUrl
            );

            $keyboard = [
                [
                    ['text' => "⬅️", 'callback_data' => "nav_yt:bwd:$currentPage"],
                    ['text' => $userLang == 'my' ? "🎧 ဒေါင်းလုပ်" : "🎧 Download", 'callback_data' => "nav_yt:select:$currentPage"],
                    ['text' => "➡️", 'callback_data' => "nav_yt:fwd:$currentPage"]
                ],
                [['text' => ($userLang == 'my' ? "စာမျက်နှာ " : "Page ") . ($currentPage + 1) . "/" . $totalResults, 'callback_data' => "nav_yt:noop:$currentPage"]]
            ];

            editMessageText($chat_id, $message_id, $messageText, $keyboard);
             unlink("sessions/search$chat_id.txt");

        } else {
  //      $file = "sessions/search$chat_id.txt";
//if (file_exists($file)) {
 //   unlink($file);
  unlink("sessions/search$chat_id.txt");
//}
            $noResultsText = sprintf($strings['no_results'], 'YouTube', $query);
            editMessageText($chat_id, $message_id, $noResultsText);
        }
    }
    // Spotify Search
    elseif ($action === 'search_sp') {
        $searchingText = $userLang == 'my' ? "Spotify တွင်ရှာနေပါသည်..." : "Searching Spotify...";
        answerCallbackQuery($callback_id, $searchingText);
        $tracks = searchSpotify($query, $apiEndpoints);
        
        if (!empty($tracks)) {
            $data = getData($config['data_file']);
            $data['userStates'][$user_id] = [
                'spSearchResults' => $tracks,
                'currentPage' => 0,
                'query' => $query,
                'lastActivity' => date('Y-m-d H:i:s')
            ];
            saveData($data, $config['data_file']);

            $track = $tracks[0];
            $totalTracks = count($tracks);
            $currentPage = 0;

            $messageText = sprintf($strings['sp_result'],
                htmlspecialchars($track['trackName'] ?? 'N/A'),
                htmlspecialchars($track['artist'] ?? 'N/A'),
                htmlspecialchars($track['album'] ?? 'N/A'),
                htmlspecialchars($track['duration'] ?? 'N/A'),
                htmlspecialchars($track['image'] ?? '')
            );
               
            $keyboard = [
                [
                    ['text' => "⬅️", 'callback_data' => "nav_sp:bwd:$currentPage"],
                    ['text' => $userLang == 'my' ? "🎧 ဒေါင်းလုပ်" : "🎧 Download", 'callback_data' => "nav_sp:select:$currentPage"],
                    ['text' => "➡️", 'callback_data' => "nav_sp:fwd:$currentPage"]
                ],
                [['text' => ($userLang == 'my' ? "စာမျက်နှာ " : "Page ") . ($currentPage + 1) . "/" . $totalTracks, 'callback_data' => "nav_sp:noop:$currentPage"]]
            ];
            
            editMessageText($chat_id, $message_id, $messageText, $keyboard);
            unlink("sessions/search$chat_id.txt");

        } else {
 unlink("sessions/search$chat_id.txt");
            $noResultsText = sprintf($strings['no_results'], 'Spotify', $query);
            editMessageText($chat_id, $message_id, $noResultsText);
        }
    }
    
    // YouTube Navigation
    elseif (strpos($action, 'nav_yt') === 0) {
        $nav_parts = explode(':', $action);
        if (count($nav_parts) < 3) {
            answerCallbackQuery($callback_id, $strings['invalid_command'], true);
            return;
        }
        
        $sub_action = $nav_parts[1];
        $currentPage = (int)$nav_parts[2];

        $data = getData($config['data_file']);
        if (!isset($data['userStates'][$user_id]['ytSearchResults'])) {
            answerCallbackQuery($callback_id, $strings['session_expired'], true);
            editMessageText($chat_id, $message_id, $strings['session_expired']);
            return;
        }

        $results = $data['userStates'][$user_id]['ytSearchResults'];
        $totalResults = count($results);

        if ($sub_action === 'select') {
            $preparingText = sprintf($strings['download_preparing'], 'YouTube');
            answerCallbackQuery($callback_id, $preparingText);
            $selectedVideo = $results[$currentPage] ?? null;
            if ($selectedVideo && !empty($selectedVideo['url'])) {
                $processingText = $userLang == 'my' ? 
                    "⚙️ " . htmlspecialchars($selectedVideo['title']) . " အတွက်ဒေါင်းလုပ်လုပ်ဆောင်နေပါတယ်..." :
                    "⚙️ Processing download for: " . htmlspecialchars($selectedVideo['title']) . "...";
                editMessageText($chat_id, $message_id, $processingText);
                setCooldown($user_id, $config);

                // Clear search results for this user
                unset($data['userStates'][$user_id]);
                saveData($data, $config['data_file']);

                processYouTubeUrl($selectedVideo['url'], $chat_id, $message_id, $apiEndpoints, $userLang);
                
                
            } else {
                $errorMsg = $userLang == 'my' ? 
                    "❌ ရွေးချယ်ထားသောဗီဒီယို၏လင့်ခ်ကိုမတွေ့ရှိပါ။" :
                    "❌ Could not find the selected video's URL.";
                editMessageText($chat_id, $message_id, $errorMsg);
            }
            return;
        }

        $newPage = $currentPage;
        if ($sub_action === 'fwd') $newPage = ($currentPage + 1) % $totalResults;
        if ($sub_action === 'bwd') $newPage = ($currentPage - 1 + $totalResults) % $totalResults;
        
        if ($newPage !== $currentPage || $sub_action === 'noop') {
            $video = $results[$newPage];
            if (!$video) {
                answerCallbackQuery($callback_id, $strings['invalid_selection'], true);
                return;
            }

            // Extract video ID for thumbnail
            preg_match('/(?:v=|\/)([\w-]{11})/', $video['url'], $matches);
            $videoId = $matches[1] ?? '';
            $imageUrl = "https://i.ytimg.com/vi/$videoId/hqdefault.jpg";

            $messageText = sprintf($strings['yt_result'], 
                htmlspecialchars($video['title'] ?? ($userLang == 'my' ? 'မသိသောခေါင်းစဉ်' : 'Unknown')),
                htmlspecialchars($video['author'] ?? ($userLang == 'my' ? 'မသိသောတေးရေး' : 'Unknown')),
                $imageUrl
            );

            $keyboard = [
                [
                    ['text' => "⬅️", 'callback_data' => "nav_yt:bwd:$newPage"],
                    ['text' => $userLang == 'my' ? "🎧 ဒေါင်းလုပ်" : "🎧 Download", 'callback_data' => "nav_yt:select:$newPage"],
                    ['text' => "➡️", 'callback_data' => "nav_yt:fwd:$newPage"]
                ],
                [['text' => ($userLang == 'my' ? "စာမျက်နှာ " : "Page ") . ($newPage + 1) . "/" . $totalResults, 'callback_data' => "nav_yt:noop:$newPage"]]
            ];

            try {
                $editResult = editMessageText($chat_id, $message_id, $messageText, $keyboard);
                if (!$editResult['ok']) {
                    error_log("Failed to edit message: " . json_encode($editResult));
                }
            } catch (Exception $e) {
                error_log("Edit message error: " . $e->getMessage());
            }
            
            $data['userStates'][$user_id]['currentPage'] = $newPage;
            $data['userStates'][$user_id]['lastActivity'] = date('Y-m-d H:i:s');
            saveData($data, $config['data_file']);
        }
        answerCallbackQuery($callback_id);
    }
    // Spotify Navigation
    elseif (strpos($action, 'nav_sp') === 0) {
        $nav_parts = explode(':', $action);
        if (count($nav_parts) < 3) {
            answerCallbackQuery($callback_id, $strings['invalid_command'], true);
            return;
        }
        
        $sub_action = $nav_parts[1];
        $currentPage = (int)$nav_parts[2];

        $data = getData($config['data_file']);
        if (!isset($data['userStates'][$user_id]['spSearchResults'])) {
            answerCallbackQuery($callback_id, $strings['session_expired'], true);
            editMessageText($chat_id, $message_id, $strings['session_expired']);
            return;
        }

        $tracks = $data['userStates'][$user_id]['spSearchResults'];
        $totalTracks = count($tracks);

        if ($sub_action === 'select') {
            $preparingText = sprintf($strings['download_preparing'], 'Spotify');
            answerCallbackQuery($callback_id, $preparingText);
            $selectedTrack = $tracks[$currentPage] ?? null;
            if ($selectedTrack && !empty($selectedTrack['spotifyUrl'])) {
                $processingText = $userLang == 'my' ? 
                    "⚙️ " . htmlspecialchars($selectedTrack['trackName']) . " အတွက်ဒေါင်းလုပ်လုပ်ဆောင်နေပါတယ်..." :
                    "⚙️ Processing download for: " . htmlspecialchars($selectedTrack['trackName']) . "...";
                editMessageText($chat_id, $message_id, $processingText);
                setCooldown($user_id, $config);

                // Clear search results for this user
                unset($data['userStates'][$user_id]);
                saveData($data, $config['data_file']);

                processSpotifyUrl($selectedTrack['spotifyUrl'], $chat_id, $message_id, $apiEndpoints, $userLang);
            } else {
                $errorMsg = $userLang == 'my' ? 
                    "❌ ရွေးချယ်ထားသောသီချင်း၏လင့်ခ်ကိုမတွေ့ရှိပါ။" :
                    "❌ Could not find the selected track's URL.";
                editMessageText($chat_id, $message_id, $errorMsg);
            }
        } else {
            $newPage = $currentPage;
            if ($sub_action === 'fwd') $newPage = ($currentPage + 1) % $totalTracks;
            if ($sub_action === 'bwd') $newPage = ($currentPage - 1 + $totalTracks) % $totalTracks;
            
            $track = $tracks[$newPage];
            $messageText = sprintf($strings['sp_result'],
                htmlspecialchars($track['trackName'] ?? 'N/A'),
                htmlspecialchars($track['artist'] ?? 'N/A'),
                htmlspecialchars($track['album'] ?? 'N/A'),
                htmlspecialchars($track['duration'] ?? 'N/A'),
                htmlspecialchars($track['image'] ?? '')
            );
               
            $keyboard = [
                [
                    ['text' => "⬅️", 'callback_data' => "nav_sp:bwd:$newPage"],
                    ['text' => $userLang == 'my' ? "🎧 ဒေါင်းလုပ်" : "🎧 Download", 'callback_data' => "nav_sp:select:$newPage"],
                    ['text' => "➡️", 'callback_data' => "nav_sp:fwd:$newPage"]
                ],
                [['text' => ($userLang == 'my' ? "စာမျက်နှာ " : "Page ") . ($newPage + 1) . "/" . $totalTracks, 'callback_data' => "nav_sp:noop:$newPage"]]
            ];
            
            try {
                $editResult = editMessageText($chat_id, $message_id, $messageText, $keyboard);
                if (!$editResult['ok']) {
                    error_log("Failed to edit message: " . json_encode($editResult));
                }
            } catch (Exception $e) {
                error_log("Edit message error: " . $e->getMessage());
            }
            
            $data['userStates'][$user_id]['currentPage'] = $newPage;
            $data['userStates'][$user_id]['lastActivity'] = date('Y-m-d H:i:s');
            saveData($data, $config['data_file']);
            answerCallbackQuery($callback_id);
        }
    }
    elseif (strpos($action, 'yt_dl') === 0) {
    $parts = explode(':', $action);
    if (count($parts) < 3) return;
    
    $format = $parts[1];
    $videoId = $parts[2];
    $youtubeUrl = "https://youtu.be/$videoId";
    $message_id = $callback['message']['message_id'];
    
    $processingText = $userLang == 'my' ? 
        "⚙️ သင့်ရွေးချယ်မှုအတွက်ဒေါင်းလုပ်ပြင်ဆင်နေပါသည်..." :
        "⚙️ Preparing your download selection...";
    
    answerCallbackQuery($callback_id, $processingText);
        editMessageCaption($chat_id, $message_id, $processingText);
    // Get video info again
  //  $infoUrl = $apiEndpoints['youtube_info'] . urlencode($youtubeUrl);
 //   $infoData = json_decode(@file_get_contents($infoUrl), true);
    $infoData = getYouTubeVideoInfo($youtubeUrl);
    if (!$infoData || !$infoData['success']) {
        $errorMsg = $userLang == 'my' ? 
            "❌ YouTube ဗီဒီယိုအချက်အလက်များကိုရယူ၍မရပါ။" :
            "❌ YouTube video information could not be retrieved.";
        editMessageCaption($chat_id, $message_id, $errorMsg);
        return;
    }
    
 // Output: 192000 (milliseconds)
    // Process download using Cobalt API
  //  $cobaltUrl = "https://cobalt.ashlynn.workers.dev/download?url=" . urlencode($youtubeUrl) . 
           //     "&downloadMode=" . ($format === 'audio' ? 'audio' : 'video');
  
    
    // First edit the message back to text while processing
  //  editMessageCaption($chat_id, $message_id, $processingText);
    
    // Then send the appropriate media type based on format
if ($format === 'audio') {
    // Send processing status
    $processingMsg = $userLang == 'my' ? 
        "🎵 အသံဖိုင်ပြင်ဆင်နေပါသည်..." : 
        "🎵 Preparing audio file...";
    editMessageCaption($chat_id, $message_id, $processingMsg);

  //  $mp3 = "https://cobalt.itz-ashlynn.workers.dev/download?url=" . urlencode($youtubeUrl)."&downloadMode=audio";
  //$mp3 = "https://bj-yt-downloader.vercel.app/api/download?url."&format=mp3";
 // $mp3 = "https://itachibot.site/api/yt.php?url=". urlencode($youtubeUrl)."&format_code=140";
 $mp3 = "https://mp3.manzoor76b.workers.dev/?url=". urlencode($youtubeUrl);
    $dlmp3 = json_decode(@file_get_contents($mp3), true);

    if (!$dlmp3 || !$dlmp3['status'] || empty($dlmp3['output'])) {
        $errorMsg = $userLang == 'my' ? 
            "❌ အသံဖိုင်ဒေါင်းလုပ်ရယူရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to download audio. Please try again later.";
        editMessageCaption($chat_id, $message_id, $errorMsg);
        return;
    }

    // Download file with progress update
    $dl3 = $dlmp3['output'];
   $file = urlencode($infoData['title'] . ' - ' . $infoData['author']) . '.mp3';
    
    $downloadStatus = $userLang == 'my' ? 
        "📥 အသံဖိုင်ဒေါင်းလုပ်ဆွဲနေပါသည်..." : 
        "📥 Downloading audio file...";
    editMessageCaption($chat_id, $message_id, $downloadStatus);
    
 //   $downloadResult = downloadFileWithProgress($dl3, $file, function($progress) use ($chat_id, $message_id, $userLang) {
//      $message = $userLang == 'my' ? 
//            "📥 ဒေါင်းလုပ်ဆွဲနေပါသည်... //($progress%)" : 
 //           "📥 Downloading... ($progress%)";
//        editMessageCaption($chat_id, $message_id, $message);
//    });

  //  if (!$downloadResult) {
 //       $errorMsg = $userLang == 'my' ? /            "❌ ဖိုင်ဒေါင်းလုပ်ဆွဲရာတွင်အမှားတစ်ခုဖြစ်နေပါသည်။" :
//            "❌ Error occurred while downloading the file.";
  //      editMessageCaption($chat_id, $message_id, $errorMsg);
 //       return;
 //   }

    // Prepare metadata
    $title = $infoData['title'] ?? ($userLang == 'my' ? 'မသိသောခေါင်းစဉ်' : 'Unknown Title');
        $duration = $infoData['duration'] ?? '0';// Input format (MM:SS)
$validated_duration = validateAudioDuration($duration);
    $thumb = $infoData['thumbnail'] ?? "https://i.ytimg.com/vi/$videoId/hqdefault.jpg";
    $artist = $infoData['author'] ?? ($userLang == 'my' ? 'မသိသောတေးရေး' : 'Unknown Author');
    
    // Send upload status
    $uploadStatus = $userLang == 'my' ? 
        "📤 အသံဖိုင်တင်နေပါသည်..." : 
        "📤 Uploading audio file...";
    editMessageCaption($chat_id, $message_id, $uploadStatus);
    $keyboard = [
        [
        ['text' => "💐 Join Our Channel", 'url' => "https://t.me/Yagami_xlight"]
    ]
    ];
    // Send as audio
    $result = sendAudioStream(
        $chat_id,
        $dl3,
        $title,
        isset($validated_duration) ? floor($validated_duration / 1000) : 0,
        $thumb,
        $artist,
        $userLang,
        $keyboard
    );
    
    // Clean up
  //  @unlink($file);
  if($result['ok']){
    deleteMessage($chat_id, $message_id);
   }

} else {
    // Video processing
    $processingMsg = $userLang == 'my' ? 
        "🎬 ဗီဒီယိုဖိုင်ပြင်ဆင်နေပါသည်..." : 
        "🎬 Preparing video file...";
    editMessageCaption($chat_id, $message_id, $processingMsg);

  //  $mp4 = "https://tele-social.vercel.app/down?url=" . urlencode($youtubeUrl);
  // $mp4 = "https://itachibot.site/api/yt.php?url=". urlencode($youtubeUrl)."&format_code=18";
    $mp4 = "https://bj-yt-downloader.vercel.app/api/download?url=". urlencode($youtubeUrl) ."&format=mp4";
    $dlmp4 = json_decode(@file_get_contents($mp4), true);

    if (!$dlmp4 || !$dlmp4['ok'] || empty($dlmp4['download_url'])) {
        $errorMsg = $userLang == 'my' ? 
            "❌ ဗီဒီယိုဒေါင်းလုပ်ရယူရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to download video. Please try again later.";
        editMessageCaption($chat_id, $message_id, $errorMsg);
        return;
    }

    // Download file with progress updates
    $dl = $dlmp4['download_url'];
//    $tempFile = $dlmp4['result']['filename'];
    
  $downloadStatus = $userLang == 'my' ? 
        "📥 ဗီဒီယိုဒေါင်းလုပ်ဆွဲနေပါသည်..." : 
        "📥 Downloading video file...";
    editMessageCaption($chat_id, $message_id, $downloadStatus);
    
  //  $downloadResult = downloadFileWithProgress($dl, $tempFile, function($progress) use ($chat_id, $message_id, $userLang) {
    //    $message = $userLang == 'my' ? 
    //        "📥 ဒေါင်းလုပ်ဆွဲနေပါသည်... ($progress%)" : 
  //          "📥 Downloading... ($progress%)";
  //      editMessageCaption($chat_id, $message_id, $message);
//    });

 //   if (!$downloadResult) {
   //     $errorMsg = $userLang == 'my' ? 
 //           "❌ ဖိုင်ဒေါင်းလုပ်ဆွဲရာတွင်အမှားတစ်ခုဖြစ်နေပါသည်။" :
    //        "❌ Error occurred while downloading the file.";
 //       editMessageCaption($chat_id, $message_id, $errorMsg);
 //       return;
 //   }

    // Prepare metadata
    $caption = $userLang == 'my' ? 
        '🎬 [Music Bot](https://t.me/khinXZaw_musicbot) မှဒေါင်းလုပ်ဆွဲပြီး | 🔧 Powered by @ItachiXCoder' :
        '🎬 Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot) | 🔧 Powered by @ItachiXCoder';
    
    $keyboard = [
        [['text' => "💐 Join Our Channel", 'url' => "https://t.me/Yagami_xlight"]]
    ];

    // Send upload status
    $uploadStatus = $userLang == 'my' ? 
        "📤 ဗီဒီယိုတင်နေပါသည်..." : 
        "📤 Uploading video file...";
    editMessageCaption($chat_id, $message_id, $uploadStatus);
    $duration_vd = $infoData['duration'] ?? 0;// Input format (MM:SS)
$durationms = validateAudioDuration($duration_vd);
    // Try to send video using the robust sendVideoStream function
    $result = sendVideoStream(
        $chat_id, 
        $dl, 
        $infoData['title'] ?? null, 
         isset($durationms) ? floor($durationms / 1000) : 0,
        "https://i.ytimg.com/vi/$videoId/hqdefault.jpg",
        $caption,
        $userLang,
        $message_id
    );

    // Clean up
   // @unlink($tempFile);

    // If video sending failed, try fallback methods
    if (!$result['ok']) {
        // First fallback: Try sending as video without streaming support
        $uploadStatus = $userLang == 'my' ? 
            "📤 ဗီဒီယိုတင်နေပါသည် (အခြားနည်းလမ်း)..." : 
            "📤 Uploading video file (alternative method)...";
        editMessageCaption($chat_id, $message_id, $uploadStatus);

        $result = apiRequest('sendVideo', [
            'chat_id' => $chat_id,
            'video' => new CURLFile($dl),
            'caption' => $caption,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
            'supports_streaming' => true
        ]);
        deleteMessage($chat_id, $message_id);
        if (!$result['ok']) {
            // Second fallback: Try sending as document
            $uploadStatus = $userLang == 'my' ? 
                "📤 ဖိုင်တင်နေပါသည် (Document ဖြင့်)..." : 
                "📤 Uploading file (as document)...";
            editMessageCaption($chat_id, $message_id, $uploadStatus);

            $result = apiRequest('sendDocument', [
                'chat_id' => $chat_id,
                'document' => new CURLFile($dl),
                'caption' => $caption,
                'parse_mode' => 'Markdown',
                'reply_markup' => json_encode(['inline_keyboard' => $keyboard])
            ]);
            deleteMessage($chat_id, $message_id);
            if (!$result['ok']) {
            // Usage example:

    // Handle error
                // Final fallback: Send download link as text
                $errorMsg = $userLang == 'my' ? 
                    "❌ မီဒီယာဖိုင်ပို့ဆောင်ရန်မအောင်မြင်ပါ။ ဒေါင်းလုပ် link: [Download Link]($dl)" :
                    "❌ Failed to send media file. Download link: [Download Link]($dl)";
                //sendMessage($chat_id, $errorMsg);
                apiRequest('sendMessage', [
                'chat_id' => $chat_id,
        //        'document' => new CURLFile($dl),
                'text' => $errorMsg,
                'parse_mode' => 'Markdown',
                ]);
            
            }
        }
    }
    
   
}
    
    if (!$result['ok']) {
        error_log("Failed to send media: " . json_encode($result));
        $errorMsg = $userLang == 'my' ? 
            "❌ ဖိုင်ပို့ရန်မအောင်မြင်ပါ။ ကျေးဇူးပြု၍နောက်မှပြန်ကြိုးစားပါ။" :
            "❌ Failed to send file. Please try again later.";
        editMessageCaption($chat_id, $message_id, $errorMsg);
    }
}// Add this to your callback handler
elseif (strpos($action, 'tt_dl') === 0) {
    $parts = explode(':', $action);
    if (count($parts) < 3) return;
    
    $format = $parts[1];
    $tiktokUrl = base64_decode($parts[2]);
    $message_id = $callback['message']['message_id'];
    
    // Processing messages
    $processingText = $userLang == 'my' ? 
        "⚙️ သင့်ရွေးချယ်မှုအတွက်ဒေါင်းလုပ်ပြင်ဆင်နေပါသည်..." :
        "⚙️ Preparing your download selection...";
    
    $errorPrefix = $userLang == 'my' ? "❌ မအောင်မြင်ပါ" : "❌ Failed";
    $successSuffix = $userLang == 'my' ? 
        "မှဒေါင်းလုပ်ဆွဲပြီး | 🔧 Powered by @ItachiXCoder" : 
        " | 🔧 Powered by @ItachiXCoder";
    
    answerCallbackQuery($callback_id, $processingText);
    
    // Get TikTok info
    $apiUrl = "https://www.tikwm.com/api/?url=" . urlencode($tiktokUrl);
    $response = @file_get_contents($apiUrl);
    $data = $response ? json_decode($response, true) : null;

    if (!$data || !isset($data['data'])) {
        $errorMsg = $userLang == 'my' ? 
            "❌ TikTok အချက်အလက်များကိုရယူ၍မရပါ" :
            "❌ Could not retrieve TikTok information";
        editMessageText($chat_id, $message_id, $errorMsg);
        return;
    }

    $videoData = $data['data'];
    $isPhoto = (!$videoData['duration'] && isset($videoData['images']));
    
    // Common parameters
    $keyboard = [
        [['text' => ($userLang == 'my' ? "💐 ကျွန်ုပ်တို့၏ချန်နယ်" : "💐 Join Our Channel"), 
          'url' => "https://t.me/Yagami_xlight"]]
    ];
    $replyMarkup = json_encode(['inline_keyboard' => $keyboard]);
    
    editMessageText($chat_id, $message_id, $processingText);
    
    switch ($format) {
        case 'audio':
            $audioUrl = $videoData['music_info']['play'] ?? null;
            if (!$audioUrl) {
                $errorMsg = "$errorPrefix - " . ($userLang == 'my' ? 
                    "အသံဖိုင်ကိုရယူ၍မရပါ" : "Could not get audio file");
                editMessageText($chat_id, $message_id, $errorMsg);
                return;
            }
            
            $caption = '🎵 ' . ($userLang == 'my' ? 
                "[Music Bot](https://t.me/khinXZaw_musicbot) $successSuffix" : 
                "Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot)$successSuffix");
            
            $result = apiRequest('sendAudio', [
                'chat_id' => $chat_id,
                'audio' => $audioUrl,
                'caption' => $caption,
                'parse_mode' => 'Markdown',
                'title' => $videoData['music_info']['title'] ?? ($userLang == 'my' ? 'မသိသောသီချင်း' : 'Unknown Track'),
                'performer' => $videoData['music_info']['author'] ?? ($userLang == 'my' ? 'မသိသောတေးရေး' : 'Unknown Artist'),
                'duration' => $videoData['music_info']['duration'] ?? 0,
                'thumb' => $videoData['music_info']['cover'] ?? null,
                'reply_markup' => $replyMarkup
            ]);
            break;
            
        case 'video':
            $videoUrl = $isPhoto ? null : ($videoData['play'] ?? null);
            if (!$videoUrl) {
                $errorMsg = "$errorPrefix - " . ($userLang == 'my' ? 
                    "ဗီဒီယိုဖိုင်ကိုရယူ၍မရပါ" : "Could not get video file");
                editMessageText($chat_id, $message_id, $errorMsg);
                return;
            }
            
            $caption = '🎬 ' . ($userLang == 'my' ? 
                "[Music Bot](https://t.me/khinXZaw_musicbot) $successSuffix" : 
                "Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot)$successSuffix");
            
            $result = apiRequest('sendVideo', [
                'chat_id' => $chat_id,
                'video' => $videoUrl,
                'duration' => $videoData['duration'] ?? 0,
                'caption' => $caption,
                'parse_mode' => 'Markdown',
                'supports_streaming' => true,
                'reply_markup' => $replyMarkup
            ]);
            break;
            
        case 'photos':
            if (!$isPhoto) {
                $errorMsg = "$errorPrefix - " . ($userLang == 'my' ? 
                    "ဓာတ်ပုံများကိုရယူ၍မရပါ" : "Could not get photos");
                editMessageText($chat_id, $message_id, $errorMsg);
                return;
            }
            $mediaBatch = array_chunk($videoData['images'], 10); // ပုံ 10 ပုံစီ ခွဲမယ်

foreach ($mediaBatch as $batchIndex => $batchImages) {
    $mediaGroup = [];
    foreach ($batchImages as $index => $imageUrl) {
        $mediaGroup[] = [
            'type' => 'photo',
            'media' => $imageUrl,
            'caption' => ($batchIndex === 0 && $index === 0) ? (
                '🖼️ ' . ($userLang == 'my' ?
                    "[Music Bot](https://t.me/khinXZaw_musicbot) $successSuffix" :
                    "Downloaded via [Music Bot](https://t.me/khinXZaw_musicbot)$successSuffix")
            ) : '',
            'parse_mode' => 'Markdown'
        ];
    }

    $result = apiRequest('sendMediaGroup', [
        'chat_id' => $chat_id,
        'media' => json_encode($mediaGroup)
    ]);
}
            

            break;
            
        default:
            return;
    }
    
    // Cleanup if successful
    if (isset($result['ok']) && $result['ok']) {
        deleteMessage($chat_id, $message_id);
    }

}elseif (strpos($data, 'lyrics_') === 0) {
        $trackId = substr($data, 7); // Remove 'lyrics_' prefix
        
        answerCallbackQuery($callback_id, $strings['lyrics_loading']);
        
        // We need to get track name and artist from the audio message caption or store it somewhere
        // For now, we'll use generic names and fetch from lyrics API
        $lyricsData = getSpotifyLyrics($trackId, $userLang);
        
        if ($lyricsData['success']) {
            $trackName = $lyricsData['track'] ?? ($userLang == 'my' ? 'မသိသောသီချင်း' : 'Unknown Track');
            $artist = $lyricsData['artist'] ?? ($userLang == 'my' ? 'မသိသောအဆိုရှင်' : 'Unknown Artist');
        } else {
            $trackName = $userLang == 'my' ? 'မသိသောသီချင်း' : 'Unknown Track';
            $artist = $userLang == 'my' ? 'မသိသောအဆိုရှင်' : 'Unknown Artist';
        }
        
        showLyrics($chat_id, $trackId, $trackName, $artist, $userLang, $message_id);
       
 }   elseif (strpos($action, 'lyrics_back') === 0) {
        $parts = explode(':', $action);
        if (count($parts) >= 2) {
            $originalMsgId = $parts[1];
            deleteMessage($chat_id, $message_id);
        }
    }
}
?>