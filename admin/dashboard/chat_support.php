<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

checkLogin();

// Function to get data from any table
function getTableData($conn, $table, $condition = '') {
    try {
        $sql = "SELECT * FROM " . $table;
        if ($condition) {
            $sql .= " WHERE " . $condition;
        }
        $stmt = $conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return ["error" => $e->getMessage()];
    }
}

// Function to process chat queries
function processChatQuery($conn, $query) {
    $query = strtolower($query);
    
    // Enquiries related queries
    if (strpos($query, 'enquiry') !== false || strpos($query, 'enquiries') !== false) {
        $date_condition = extractDateCondition($query);
        $data = getTableData($conn, 'enquiries', $date_condition);
        
        return [
            'type' => 'enquiries',
            'date_condition' => $date_condition,
            'count' => count($data),
            'data' => $data
        ];
    }
    
    // Alumni related queries
    if (strpos($query, 'alumni') !== false) {
        $condition = '';
        
        // Check for year specific queries
        if (preg_match('/year (\d{4})/', $query, $matches)) {
            $condition = "graduation_year = '" . $matches[1] . "'";
        }
        // Check for course specific queries
        elseif (preg_match('/course ([\w\s]+)/', $query, $matches)) {
            $condition = "course LIKE '%" . $matches[1] . "%'";
        }
        
        $data = getTableData($conn, 'alumni', $condition);
        return [
            'type' => 'alumni',
            'count' => count($data),
            'data' => $data
        ];
    }
    
    // News/Events related queries
    if (strpos($query, 'news') !== false || strpos($query, 'event') !== false) {
        $condition = '';
        
        // Check for special events
        if (strpos($query, 'special') !== false) {
            $condition = "is_special = 1";
        }
        // Check for date specific queries
        elseif (preg_match('/(\d{2}[-\/]\d{2}[-\/]\d{4})/', $query, $matches)) {
            $date = date('Y-m-d', strtotime(str_replace('/', '-', $matches[1])));
            $condition = "event_date = '$date'";
        }
        
        $data = getTableData($conn, 'news_events', $condition);
        return [
            'type' => 'news_events',
            'count' => count($data),
            'data' => $data
        ];
    }
    
    // Admin users related queries
    if (strpos($query, 'admin') !== false || strpos($query, 'user') !== false) {
        $condition = '';
        
        // Check for active/inactive status
        if (strpos($query, 'active') !== false) {
            $condition = "status = 'active'";
        } elseif (strpos($query, 'inactive') !== false) {
            $condition = "status = 'inactive'";
        }
        
        $data = getTableData($conn, 'admin_users', $condition);
        return [
            'type' => 'admin_users',
            'count' => count($data),
            'data' => $data
        ];
    }
    
    // Default response
    return [
        'type' => 'help',
        'message' => "I can help you with information about:
        
1. Enquiries:
   - \"Show today's enquiries\"
   - \"How many enquiries on DD/MM/YYYY?\"

2. Alumni:
   - \"Show alumni from year 2020\"
   - \"List alumni from CSE course\"
   - \"Total number of alumni\"

3. News & Events:
   - \"Show special events\"
   - \"List events on DD/MM/YYYY\"
   - \"Show recent news\"

4. Admin Users:
   - \"Show active admin users\"
   - \"List all admin users\"
   - \"Show inactive admins\""
    ];
}

function extractDateCondition($query) {
    // Check for specific date
    if (preg_match('/(\d{2}[-\/]\d{2}[-\/]\d{4})/', $query, $matches)) {
        $date = date('Y-m-d', strtotime(str_replace('/', '-', $matches[1])));
        return "DATE(created_at) = '$date'";
    }
    // Check for relative dates
    elseif (preg_match('/today|yesterday|tomorrow/', $query, $matches)) {
        switch($matches[0]) {
            case 'yesterday':
                return "DATE(created_at) = DATE(NOW() - INTERVAL 1 DAY)";
            case 'tomorrow':
                return "DATE(created_at) = DATE(NOW() + INTERVAL 1 DAY)";
            default:
                return "DATE(created_at) = CURRENT_DATE()";
        }
    }
    // Check for date ranges
    elseif (strpos($query, 'last') !== false) {
        if (strpos($query, 'week') !== false) {
            return "created_at >= DATE_SUB(NOW(), INTERVAL 1 WEEK)";
        } elseif (strpos($query, 'month') !== false) {
            return "created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
        }
    }
    return '';
}

// Handle chat query submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $response = processChatQuery($conn, $_POST['query']);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

ob_start();
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Chat Support System</h3>
                </div>
                <div class="card-body">
                    <div id="chat-messages" class="mb-4" style="height: 400px; overflow-y: auto;">
                        <!-- Chat messages will appear here -->
                    </div>
                    <form id="chat-form">
                        <div class="input-group">
                            <input type="text" class="form-control" id="chat-input" placeholder="Ask about database information...">
                            <button class="btn btn-primary" type="submit">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const input = document.getElementById('chat-input');
    const query = input.value.trim();
    if (!query) return;
    
    addMessage('user', query);
    
    fetch('chat_support.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'query=' + encodeURIComponent(query)
    })
    .then(response => response.json())
    .then(data => {
        let responseMessage = '';
        
        switch(data.type) {
            case 'enquiries':
                responseMessage = formatEnquiriesResponse(data);
                break;
            case 'alumni':
                responseMessage = formatAlumniResponse(data);
                break;
            case 'news_events':
                responseMessage = formatNewsEventsResponse(data);
                break;
            case 'admin_users':
                responseMessage = formatAdminUsersResponse(data);
                break;
            default:
                responseMessage = data.message;
        }
        
        addMessage('bot', responseMessage);
    })
    .catch(error => {
        addMessage('bot', 'Sorry, there was an error processing your request.');
    });
    
    input.value = '';
});

function formatEnquiriesResponse(data) {
    let response = `Found ${data.count} enquiries`;
    if (data.date_condition) {
        response += ` for the specified period`;
    }
    response += ':\n\n';
    
    if (data.count > 0) {
        data.data.forEach(enquiry => {
            response += `- ${enquiry.name} (${enquiry.email})\n`;
            response += `  Subject: ${enquiry.subject}\n`;
            response += `  Date: ${new Date(enquiry.created_at).toLocaleDateString()}\n\n`;
        });
    }
    return response;
}

function formatAlumniResponse(data) {
    let response = `Found ${data.count} alumni records:\n\n`;
    
    if (data.count > 0) {
        data.data.forEach(alumni => {
            response += `- ${alumni.name}\n`;
            response += `  Course: ${alumni.course} (${alumni.graduation_year})\n`;
            response += `  Current: ${alumni.current_position} at ${alumni.company}\n`;
            if (alumni.linkedin_url) {
                response += `  LinkedIn: ${alumni.linkedin_url}\n`;
            }
            response += '\n';
        });
    }
    return response;
}

function formatNewsEventsResponse(data) {
    let response = `Found ${data.count} news/events:\n\n`;
    
    if (data.count > 0) {
        data.data.forEach(event => {
            response += `- ${event.title}\n`;
            response += `  Event: ${event.event_name}\n`;
            response += `  Date: ${event.event_date}\n`;
            response += `  Venue: ${event.venue}\n`;
            if (event.chief_guest) {
                response += `  Chief Guest: ${event.chief_guest}\n`;
            }
            response += '\n';
        });
    }
    return response;
}

function formatAdminUsersResponse(data) {
    let response = `Found ${data.count} admin users:\n\n`;
    
    if (data.count > 0) {
        data.data.forEach(user => {
            response += `- ${user.username}\n`;
            response += `  Email: ${user.email}\n`;
            response += `  Status: ${user.status}\n`;
            response += `  Created: ${new Date(user.created_at).toLocaleDateString()}\n\n`;
        });
    }
    return response;
}

function addMessage(type, message) {
    const messagesDiv = document.getElementById('chat-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${type}-message mb-3`;
    messageDiv.innerHTML = `
        <div class="card ${type === 'user' ? 'bg-light float-end' : 'bg-primary text-white float-start'}" style="max-width: 70%;">
            <div class="card-body py-2 px-3">
                <p class="mb-0">${message.replace(/\n/g, '<br>')}</p>
            </div>
        </div>
        <div class="clearfix"></div>
    `;
    messagesDiv.appendChild(messageDiv);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}
</script>

<style>
.chat-message {
    margin-bottom: 15px;
}
p {
    color: black !important;
}

.user-message .card {
    background-color: white !important;
    color: black !important;
}

.bot-message .card {
    background-color: #ed6f26 !important;
    color: black !important
}
</style>

<?php
$content = ob_get_clean();
require_once '../includes/layout.php';
?>