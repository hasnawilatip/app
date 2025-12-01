@extends('layouts.app_sneat_superadmin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-2">🧠 Natural Language Processing</h4>
                            <p class="text-muted mb-0">Smart search, chat bot, dan voice commands dengan AI</p>
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nlpSettingsModal">
                                <i class="bx bx-cog"></i> Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NLP Tools -->
    <div class="row mb-4">
        <!-- Smart Search -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">🔍 Intelligent Search</h5>
                    <span class="badge bg-label-success">AI-Powered</span>
                </div>
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <i class="bx bx-search"></i>
                        </span>
                        <input type="text" class="form-control" id="smartSearchInput" 
                               placeholder="Cari apa saja... contoh: 'cari siswa kelas 10 yang belum bayar'"
                               autocomplete="off">
                        <button class="btn btn-primary" type="button" onclick="performSmartSearch()">
                            <i class="bx bx-search-alt"></i> Search
                        </button>
                        <button class="btn btn-outline-secondary" type="button" onclick="startVoiceSearch()">
                            <i class="bx bx-microphone" id="voiceSearchIcon"></i>
                        </button>
                    </div>
                    
                    <!-- Search Suggestions -->
                    <div id="searchSuggestions" class="border rounded p-2 mb-3" style="display: none;">
                        <small class="text-muted">Suggestions:</small>
                        <div id="suggestionsContainer"></div>
                    </div>
                    
                    <!-- Query Analysis -->
                    <div id="queryAnalysis" class="alert alert-info" style="display: none;">
                        <h6 class="alert-heading">🤖 AI Analysis</h6>
                        <div id="analysisContent"></div>
                    </div>
                    
                    <!-- Search Results -->
                    <div id="searchResults" style="display: none;">
                        <h6 class="mb-3">📊 Search Results</h6>
                        <div id="resultsContainer"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">⚡ Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @foreach($suggestions['quick_actions'] as $action)
                        <button class="btn btn-outline-primary btn-sm text-start" onclick="executeQuickSearch('{{ $action }}')">
                            <i class="bx bx-right-arrow-alt me-1"></i> {{ $action }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Bot & Document Analysis -->
    <div class="row mb-4">
        <!-- Chat Bot -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">💬 AI Assistant</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="clearChat()">
                        <i class="bx bx-refresh"></i> Clear
                    </button>
                </div>
                <div class="card-body">
                    <div id="chatContainer" class="border rounded p-3 mb-3" style="height: 300px; overflow-y: auto;">
                        <div class="text-center text-muted">
                            <i class="bx bx-bot bx-lg"></i>
                            <p class="mt-2">Halo! Saya AI Assistant. Tanyakan apa saja tentang data sekolah Anda.</p>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <input type="text" class="form-control" id="chatInput" 
                               placeholder="Ketik pesan Anda..."
                               onkeypress="if(event.key==='Enter') sendChatMessage()">
                        <button class="btn btn-primary" type="button" onclick="sendChatMessage()">
                            <i class="bx bx-send"></i>
                        </button>
                        <button class="btn btn-outline-secondary" type="button" onclick="startVoiceChat()">
                            <i class="bx bx-microphone"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Document Analysis -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">📄 Document Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Upload atau Paste Document</label>
                        <div class="input-group mb-2">
                            <input type="file" class="form-control" id="documentFile" accept=".txt,.doc,.docx,.pdf">
                            <button class="btn btn-outline-primary" onclick="uploadDocument()">
                                <i class="bx bx-upload"></i> Upload
                            </button>
                        </div>
                        <textarea class="form-control" id="documentContent" rows="5" 
                                  placeholder="Atau paste teks dokumen di sini..."></textarea>
                    </div>
                    
                    <button class="btn btn-primary w-100 mb-3" onclick="analyzeDocument()">
                        <i class="bx bx-analyse"></i> Analyze Document
                    </button>
                    
                    <div id="documentAnalysis" style="display: none;">
                        <h6>Analysis Results:</h6>
                        <div id="analysisResults"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics & Insights -->
    <div class="row mb-4">
        <!-- Search Statistics -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">📊 NLP Analytics</h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshStats()">
                        <i class="bx bx-refresh"></i> Refresh
                    </button>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="bx bx-search-alt"></i>
                                    </span>
                                </div>
                                <div>
                                    <small>Total Searches</small>
                                    <h6 class="mb-0">{{ $search_stats['total_searches'] }}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="bx bx-check-circle"></i>
                                    </span>
                                </div>
                                <div>
                                    <small>Success Rate</small>
                                    <h6 class="mb-0">{{ round(($search_stats['successful_searches'] / $search_stats['total_searches']) * 100) }}%</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-info">
                                        <i class="bx bx-time"></i>
                                    </span>
                                </div>
                                <div>
                                    <small>Avg Response</small>
                                    <h6 class="mb-0">{{ $search_stats['avg_response_time'] }}s</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-warning">
                                        <i class="bx bx-trending-up"></i>
                                    </span>
                                </div>
                                <div>
                                    <small>Trend</small>
                                    <h6 class="mb-0 text-capitalize">{{ $search_stats['search_trend'] }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Popular Queries Chart -->
                    <div>
                        <h6 class="mb-3">Popular Queries</h6>
                        <canvas id="popularQueriesChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- AI Insights -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">🧠 AI Insights</h5>
                </div>
                <div class="card-body">
                    @foreach($suggestions['insights'] as $insight)
                    <div class="d-flex align-items-start mb-3">
                        <span class="badge bg-label-info rounded-circle p-1 me-2">
                            <i class="bx bx-bulb bx-xs"></i>
                        </span>
                        <small>{{ $insight }}</small>
                    </div>
                    @endforeach
                    
                    <hr>
                    
                    <h6 class="mb-3">Recommendations</h6>
                    @foreach($suggestions['recommendations'] as $recommendation)
                    <div class="d-flex align-items-start mb-2">
                        <span class="badge bg-label-success rounded-circle p-1 me-2">
                            <i class="bx bx-check bx-xs"></i>
                        </span>
                        <small>{{ $recommendation }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Queries -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">🔥 Popular Queries</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($popular_queries as $index => $query)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-primary rounded-circle me-2">{{ $index + 1 }}</span>
                                    <small class="text-muted">Query</small>
                                </div>
                                <p class="mb-2">{{ $query }}</p>
                                <button class="btn btn-sm btn-outline-primary" onclick="executeQuickSearch('{{ $query }}')">
                                    <i class="bx bx-play"></i> Try This
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NLP Settings Modal -->
<div class="modal fade" id="nlpSettingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🧠 NLP Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="nlpSettingsForm">
                    <div class="mb-3">
                        <label class="form-label">Language Preference</label>
                        <select class="form-select" name="language_preference">
                            <option value="auto">Auto Detect</option>
                            <option value="id">Bahasa Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="search_suggestions_enabled" checked>
                        <label class="form-check-label">Enable Search Suggestions</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="voice_commands_enabled" checked>
                        <label class="form-check-label">Enable Voice Commands</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="chat_bot_enabled" checked>
                        <label class="form-check-label">Enable Chat Bot</label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="auto_complete_enabled" checked>
                        <label class="form-check-label">Enable Auto Complete</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveNLPSettings()">Save Settings</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.chat-message {
    margin-bottom: 15px;
}
.chat-message.user {
    text-align: right;
}
.chat-message.bot {
    text-align: left;
}
.chat-bubble {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 18px;
    max-width: 80%;
    word-wrap: break-word;
}
.chat-bubble.user {
    background-color: #696cff;
    color: white;
}
.chat-bubble.bot {
    background-color: #f8f9fa;
    color: #333;
    border: 1px solid #dee2e6;
}
.suggestion-item {
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 4px;
    margin: 2px;
    display: inline-block;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
}
.suggestion-item:hover {
    background-color: #e9ecef;
}
</style>
@endpush

@push('scripts')
<script>
let conversationId = null;
let voiceSearchActive = false;
let popularQueriesChart;

document.addEventListener('DOMContentLoaded', function() {
    initializeNLP();
    setupAutoComplete();
    initializePopularQueriesChart();
});

function initializeNLP() {
    // Initialize conversation
    conversationId = 'conv_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    
    // Setup search input events
    const searchInput = document.getElementById('smartSearchInput');
    searchInput.addEventListener('input', handleSearchInput);
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSmartSearch();
        }
    });
}

function setupAutoComplete() {
    const searchInput = document.getElementById('smartSearchInput');
    
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        if (query.length >= 2) {
            fetchSearchSuggestions(query);
        } else {
            hideSuggestions();
        }
    });
}

function handleSearchInput(event) {
    const query = event.target.value.trim();
    
    if (query.length >= 3) {
        // Show real-time query analysis
        analyzeQueryInRealTime(query);
    } else {
        hideQueryAnalysis();
    }
}

function analyzeQueryInRealTime(query) {
    fetch('/admin/nlp/process-query', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ query: query })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            displayQueryAnalysis(result.data);
        }
    });
}

function displayQueryAnalysis(analysis) {
    const analysisDiv = document.getElementById('queryAnalysis');
    const contentDiv = document.getElementById('analysisContent');
    
    contentDiv.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <small><strong>Intent:</strong> ${analysis.intent.action}</small><br>
                <small><strong>Confidence:</strong> ${(analysis.confidence_score * 100).toFixed(1)}%</small>
            </div>
            <div class="col-md-6">
                <small><strong>Entities:</strong> ${Object.keys(analysis.entities).join(', ') || 'None'}</small><br>
                <small><strong>Processing Time:</strong> ${analysis.processing_time}s</small>
            </div>
        </div>
    `;
    
    analysisDiv.style.display = 'block';
}

function hideQueryAnalysis() {
    document.getElementById('queryAnalysis').style.display = 'none';
}

function fetchSearchSuggestions(query) {
    fetch(`/admin/nlp/suggestions?q=${encodeURIComponent(query)}`)
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            displaySuggestions(result.suggestions);
        }
    });
}

function displaySuggestions(suggestions) {
    const suggestionsDiv = document.getElementById('searchSuggestions');
    const containerDiv = document.getElementById('suggestionsContainer');
    
    containerDiv.innerHTML = '';
    
    suggestions.slice(0, 5).forEach(suggestion => {
        const suggestionItem = document.createElement('span');
        suggestionItem.className = 'suggestion-item';
        suggestionItem.textContent = suggestion;
        suggestionItem.onclick = () => executeQuickSearch(suggestion);
        containerDiv.appendChild(suggestionItem);
    });
    
    suggestionsDiv.style.display = suggestions.length > 0 ? 'block' : 'none';
}

function hideSuggestions() {
    document.getElementById('searchSuggestions').style.display = 'none';
}

function performSmartSearch() {
    const query = document.getElementById('smartSearchInput').value.trim();
    
    if (!query) {
        Swal.fire('Error', 'Please enter a search query', 'error');
        return;
    }
    
    // Show loading
    const resultsDiv = document.getElementById('searchResults');
    const containerDiv = document.getElementById('resultsContainer');
    
    containerDiv.innerHTML = '<div class="text-center"><i class="bx bx-loader bx-spin"></i> Searching...</div>';
    resultsDiv.style.display = 'block';
    
    fetch('/admin/nlp/intelligent-search', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ query: query })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            displaySearchResults(result.data);
        } else {
            throw new Error(result.message);
        }
    })
    .catch(error => {
        containerDiv.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
    });
}

function displaySearchResults(data) {
    const containerDiv = document.getElementById('resultsContainer');
    
    let html = `
        <div class="mb-3">
            <small class="text-muted">
                Found ${data.total_results} results in ${data.search_time.toFixed(3)}s
            </small>
        </div>
    `;
    
    Object.entries(data.results).forEach(([entityType, entityData]) => {
        if (entityData.count > 0) {
            html += `
                <div class="mb-4">
                    <h6 class="text-capitalize">
                        ${entityType.replace('_', ' ')} 
                        <span class="badge bg-label-primary">${entityData.count}</span>
                    </h6>
                    <div class="row">
            `;
            
            entityData.results.slice(0, 6).forEach(item => {
                html += `
                    <div class="col-md-6 mb-2">
                        <div class="border rounded p-2">
                            <strong>${item.nama || item.name}</strong>
                            ${item.nis ? `<br><small>NIS: ${item.nis}</small>` : ''}
                            ${item.nip ? `<br><small>NIP: ${item.nip}</small>` : ''}
                            ${item.kelas ? `<br><small>Kelas: ${item.kelas.nama}</small>` : ''}
                        </div>
                    </div>
                `;
            });
            
            html += '</div></div>';
        }
    });
    
    if (data.total_results === 0) {
        html = '<div class="alert alert-info">No results found. Try a different search term.</div>';
    }
    
    containerDiv.innerHTML = html;
}

function executeQuickSearch(query) {
    document.getElementById('smartSearchInput').value = query;
    performSmartSearch();
}

function startVoiceSearch() {
    if (!('webkitSpeechRecognition' in window)) {
        Swal.fire('Error', 'Voice recognition not supported in this browser', 'error');
        return;
    }
    
    const recognition = new webkitSpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'id-ID';
    
    const icon = document.getElementById('voiceSearchIcon');
    
    recognition.onstart = function() {
        voiceSearchActive = true;
        icon.className = 'bx bx-stop text-danger';
    };
    
    recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        document.getElementById('smartSearchInput').value = transcript;
        performSmartSearch();
    };
    
    recognition.onend = function() {
        voiceSearchActive = false;
        icon.className = 'bx bx-microphone';
    };
    
    recognition.onerror = function(event) {
        console.error('Speech recognition error:', event.error);
        voiceSearchActive = false;
        icon.className = 'bx bx-microphone';
    };
    
    if (voiceSearchActive) {
        recognition.stop();
    } else {
        recognition.start();
    }
}

function sendChatMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Add user message to chat
    addChatMessage(message, 'user');
    
    // Clear input
    input.value = '';
    
    // Show typing indicator
    addTypingIndicator();
    
    // Send to backend
    fetch('/admin/nlp/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            message: message,
            conversation_id: conversationId
        })
    })
    .then(response => response.json())
    .then(result => {
        removeTypingIndicator();
        
        if (result.success) {
            addChatMessage(result.data.message || 'I understand. How can I help you further?', 'bot');
            conversationId = result.conversation_id;
        } else {
            addChatMessage('Sorry, I encountered an error. Please try again.', 'bot');
        }
    })
    .catch(error => {
        removeTypingIndicator();
        addChatMessage('Connection error. Please check your internet connection.', 'bot');
    });
}

function addChatMessage(message, sender) {
    const container = document.getElementById('chatContainer');
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `chat-message ${sender}`;
    
    const bubbleDiv = document.createElement('div');
    bubbleDiv.className = `chat-bubble ${sender}`;
    bubbleDiv.textContent = message;
    
    messageDiv.appendChild(bubbleDiv);
    container.appendChild(messageDiv);
    
    // Scroll to bottom
    container.scrollTop = container.scrollHeight;
}

function addTypingIndicator() {
    const container = document.getElementById('chatContainer');
    
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typingIndicator';
    typingDiv.className = 'chat-message bot';
    typingDiv.innerHTML = '<div class="chat-bubble bot"><i class="bx bx-dots-horizontal-rounded bx-fade-right"></i> Typing...</div>';
    
    container.appendChild(typingDiv);
    container.scrollTop = container.scrollHeight;
}

function removeTypingIndicator() {
    const indicator = document.getElementById('typingIndicator');
    if (indicator) {
        indicator.remove();
    }
}

function clearChat() {
    document.getElementById('chatContainer').innerHTML = `
        <div class="text-center text-muted">
            <i class="bx bx-bot bx-lg"></i>
            <p class="mt-2">Halo! Saya AI Assistant. Tanyakan apa saja tentang data sekolah Anda.</p>
        </div>
    `;
    conversationId = 'conv_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
}

function startVoiceChat() {
    // Similar to voice search but for chat
    startVoiceSearch(); // Reuse the same function for now
}

function uploadDocument() {
    const fileInput = document.getElementById('documentFile');
    const file = fileInput.files[0];
    
    if (!file) {
        Swal.fire('Error', 'Please select a file to upload', 'error');
        return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('documentContent').value = e.target.result;
    };
    reader.readAsText(file);
}

function analyzeDocument() {
    const content = document.getElementById('documentContent').value.trim();
    
    if (!content) {
        Swal.fire('Error', 'Please provide document content to analyze', 'error');
        return;
    }
    
    fetch('/admin/nlp/analyze-document', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ document_content: content })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            displayDocumentAnalysis(result.data);
        } else {
            throw new Error(result.message);
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Failed to analyze document: ' + error.message, 'error');
    });
}

function displayDocumentAnalysis(analysis) {
    const analysisDiv = document.getElementById('documentAnalysis');
    const resultsDiv = document.getElementById('analysisResults');
    
    let html = `
        <div class="row">
            <div class="col-md-6">
                <strong>Document Type:</strong> ${analysis.document_type}<br>
                <strong>Sentiment:</strong> <span class="badge bg-label-${getSentimentColor(analysis.sentiment)}">${analysis.sentiment}</span><br>
                <strong>Confidence:</strong> ${(analysis.confidence_score * 100).toFixed(1)}%
            </div>
            <div class="col-md-6">
                <strong>Names Found:</strong> ${analysis.entities_found.names.length}<br>
                <strong>Dates Found:</strong> ${analysis.entities_found.dates.length}<br>
                <strong>Numbers Found:</strong> ${analysis.entities_found.numbers.length}
            </div>
        </div>
        
        <hr>
        
        <div class="mb-3">
            <strong>Summary:</strong>
            <p class="text-muted">${analysis.summary}</p>
        </div>
        
        ${analysis.actionable_items.length > 0 ? `
        <div>
            <strong>Actionable Items:</strong>
            <ul>
                ${analysis.actionable_items.map(item => `<li>${item}</li>`).join('')}
            </ul>
        </div>
        ` : ''}
    `;
    
    resultsDiv.innerHTML = html;
    analysisDiv.style.display = 'block';
}

function getSentimentColor(sentiment) {
    switch(sentiment) {
        case 'positive': return 'success';
        case 'negative': return 'danger';
        default: return 'secondary';
    }
}

function initializePopularQueriesChart() {
    const ctx = document.getElementById('popularQueriesChart').getContext('2d');
    
    const queries = @json($popular_queries);
    const data = queries.map((query, index) => Math.floor(Math.random() * 50) + 10);
    
    popularQueriesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: queries,
            datasets: [{
                label: 'Search Count',
                data: data,
                backgroundColor: 'rgba(105, 108, 255, 0.8)',
                borderColor: 'rgba(105, 108, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

function saveNLPSettings() {
    const form = document.getElementById('nlpSettingsForm');
    const formData = new FormData(form);
    
    const settings = {};
    for (let [key, value] of formData.entries()) {
        settings[key] = form.querySelector(`[name="${key}"]`).type === 'checkbox' ? 
                        form.querySelector(`[name="${key}"]`).checked : value;
    }
    
    fetch('/admin/nlp/settings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(settings)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            $('#nlpSettingsModal').modal('hide');
            Swal.fire('Success', result.message, 'success');
        } else {
            throw new Error(result.message);
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Failed to save settings: ' + error.message, 'error');
    });
}

function refreshStats() {
    location.reload();
}
</script>
@endpush
