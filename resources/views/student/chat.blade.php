@extends('student.master')

@section('title', 'الشات العام')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        direction: rtl;
    }
    
    .chat-container {
        padding: 2rem 1rem;
        max-width: 1200px;
        margin: 0 auto;
        height: calc(100vh - 200px);
        display: flex;
        flex-direction: column;
    }
    
    .chat-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 15px 15px 0 0;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .chat-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .chat-subtitle {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .chat-body {
        background: white;
        flex: 1;
        display: flex;
        flex-direction: column;
        border-radius: 0 0 15px 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .chat-tabs {
        display: flex;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    
    .chat-tab {
        flex: 1;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        border: none;
        background: transparent;
        font-weight: 600;
        color: #666;
        transition: all 0.3s ease;
    }
    
    .chat-tab.active {
        background: white;
        color: #667eea;
        border-bottom: 3px solid #667eea;
    }
    
    .chat-tab:hover {
        background: #e9ecef;
    }
    
    .chat-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    .chat-messages {
        flex: 1;
        padding: 1rem;
        overflow-y: auto;
        background: #f8f9fa;
        max-height: 400px;
    }
    
    .message {
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
        border-radius: 15px;
        max-width: 70%;
        word-wrap: break-word;
        animation: fadeIn 0.3s ease;
    }
    
    .message.own {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        margin-left: auto;
        border-bottom-right-radius: 5px;
    }
    
    .message.other {
        background: white;
        color: #333;
        border: 1px solid #e9ecef;
        margin-right: auto;
        border-bottom-left-radius: 5px;
    }
    
    .message-header {
        font-size: 0.8rem;
        opacity: 0.8;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .message-content {
        font-size: 0.95rem;
        line-height: 1.4;
    }
    
    .message-time {
        font-size: 0.7rem;
        opacity: 0.6;
        margin-top: 0.25rem;
    }
    
    .chat-input-container {
        padding: 1rem;
        background: white;
        border-top: 1px solid #e9ecef;
    }
    
    .chat-input-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }
    
    .chat-input {
        flex: 1;
        padding: 0.75rem 1rem;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        font-size: 0.95rem;
        outline: none;
        transition: border-color 0.3s ease;
    }
    
    .chat-input:focus {
        border-color: #667eea;
    }
    
    .chat-send-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        transition: transform 0.2s ease;
    }
    
    .chat-send-btn:hover {
        transform: scale(1.05);
    }
    
    .chat-send-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .empty-chat {
        text-align: center;
        padding: 3rem 1rem;
        color: #666;
    }
    
    .empty-chat i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .online-indicator {
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        display: inline-block;
        margin-left: 0.5rem;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .chat-container {
            padding: 1rem 0.5rem;
            height: calc(100vh - 150px);
        }
        
        .message {
            max-width: 85%;
        }
        
        .chat-input-form {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .chat-input {
            width: 100%;
        }
    }
</style>

<div class="chat-container">
    <div class="chat-header">
        <h1 class="chat-title">💬 الشات العام</h1>
        <p class="chat-subtitle">تواصل مع زملائك في الدراسة</p>
    </div>
    
    <div class="chat-body">
        <div class="chat-tabs">
            <button class="chat-tab active" data-type="general">الشات العام</button>
            <button class="chat-tab" data-type="lessons">شات الدروس</button>
            <button class="chat-tab" data-type="folders">شات المجلدات</button>
        </div>
        
        <div class="chat-content">
            <div class="chat-messages" id="chat-messages">
                <div class="empty-chat">
                    <i class="fas fa-comments"></i>
                    <p>لا توجد رسائل بعد. ابدأ المحادثة!</p>
                </div>
            </div>
            
            <div class="chat-input-container">
                <form class="chat-input-form" id="chat-form">
                    @csrf
                    <input type="text" 
                           class="chat-input" 
                           id="message-input" 
                           placeholder="اكتب رسالتك هنا..." 
                           required>
                    <button type="submit" class="chat-send-btn" id="send-btn">
                        <i class="fas fa-paper-plane"></i> إرسال
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatMessages = document.getElementById('chat-messages');
    const messageInput = document.getElementById('message-input');
    const chatForm = document.getElementById('chat-form');
    const sendBtn = document.getElementById('send-btn');
    const chatTabs = document.querySelectorAll('.chat-tab');
    
    let currentChatType = 'general';
    let currentChatId = null;
    let refreshInterval;
    
    // تبديل التبويبات
    chatTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            chatTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentChatType = this.dataset.type;
            
            if (currentChatType === 'general') {
                currentChatId = null;
                loadGeneralChat();
            } else {
                showChatSelection();
            }
        });
    });
    
    // تحميل الشات العام
    function loadGeneralChat() {
        fetch('/student/chat/general/messages')
            .then(response => response.json())
            .then(data => {
                displayMessages(data.messages || []);
                startAutoRefresh('/student/chat/general/messages');
            })
            .catch(error => {
                console.error('خطأ في تحميل الرسائل:', error);
                showError('حدث خطأ في تحميل الرسائل');
            });
    }
    
    // عرض اختيار الدرس أو المجلد
    function showChatSelection() {
        let endpoint = currentChatType === 'lessons' ? '/student/lessons/list' : '/student/folders/list';
        
        fetch(endpoint)
            .then(response => response.json())
            .then(data => {
                displaySelectionList(data, currentChatType);
            })
            .catch(error => {
                console.error('خطأ في تحميل القائمة:', error);
                showError('حدث خطأ في تحميل القائمة');
            });
    }
    
    // عرض قائمة الاختيار
    function displaySelectionList(items, type) {
        const itemType = type === 'lessons' ? 'الدروس' : 'المجلدات';
        let html = `
            <div class="empty-chat">
                <i class="fas fa-list"></i>
                <p>اختر من ${itemType} المتاحة:</p>
                <div style="max-height: 300px; overflow-y: auto; margin-top: 1rem;">
        `;
        
        items.forEach(item => {
            html += `
                <div class="list-item" style="padding: 0.75rem; margin: 0.5rem 0; background: white; border: 1px solid #e9ecef; border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" 
                     onclick="selectChatItem('${item.id}', '${type}', '${item.name || item.title}')">
                    <strong>${item.name || item.title}</strong>
                    ${item.description ? `<p style="margin: 0.25rem 0 0 0; color: #666; font-size: 0.9rem;">${item.description}</p>` : ''}
                </div>
            `;
        });
        
        html += '</div></div>';
        chatMessages.innerHTML = html;
        
        // إضافة تأثير hover للعناصر
        document.querySelectorAll('.list-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'white';
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    }
    
    // اختيار عنصر للشات
    window.selectChatItem = function(id, type, name) {
        currentChatId = id;
        const endpoint = type === 'lessons' 
            ? `/student/lesson/${id}/chat-messages`
            : `/student/folder/${id}/chat-messages`;
        
        fetch(endpoint)
            .then(response => response.json())
            .then(data => {
                displayMessages(data.messages || []);
                startAutoRefresh(endpoint);
                
                // تحديث عنوان التبويب
                const activeTab = document.querySelector('.chat-tab.active');
                activeTab.innerHTML = `${name} <i class="fas fa-times" onclick="event.stopPropagation(); resetTab('${type}')"></i>`;
            })
            .catch(error => {
                console.error('خطأ في تحميل رسائل الشات:', error);
                showError('حدث خطأ في تحميل رسائل الشات');
            });
    };
    
    // إعادة تعيين التبويب
    window.resetTab = function(type) {
        const tabText = type === 'lessons' ? 'شات الدروس' : 'شات المجلدات';
        const activeTab = document.querySelector('.chat-tab.active');
        activeTab.innerHTML = tabText;
        currentChatId = null;
        clearInterval(refreshInterval);
        showChatSelection();
    };
    
    // عرض الرسائل
    function displayMessages(messages) {
        if (messages.length === 0) {
            chatMessages.innerHTML = `
                <div class="empty-chat">
                    <i class="fas fa-comments"></i>
                    <p>لا توجد رسائل بعد. ابدأ المحادثة!</p>
                </div>
            `;
            return;
        }
        
        const currentStudentId = {{ auth('student')->id() ?? 'null' }};
        let html = '';
        
        messages.forEach(message => {
            const isOwn = message.user_id == currentStudentId;
            const messageClass = isOwn ? 'message own' : 'message other';
            
            html += `
                <div class="${messageClass}">
                    ${!isOwn ? `
                        <div class="message-header">
                            <strong>${message.student_name || 'طالب'}</strong>
                            <span class="online-indicator"></span>
                        </div>
                    ` : ''}
                    <div class="message-content">${message.content || message.message}</div>
                    <div class="message-time">${message.time_ago || message.created_at}</div>
                </div>
            `;
        });
        
        chatMessages.innerHTML = html;
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // إرسال رسالة
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;
        
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        
        let endpoint, data;
        
        if (currentChatType === 'general') {
            endpoint = '/student/chat/general/send';
            data = { message: message };
        } else if (currentChatType === 'lessons' && currentChatId) {
            endpoint = `/student/lesson/${currentChatId}/chat`;
            data = { message: message };
        } else if (currentChatType === 'folders' && currentChatId) {
            endpoint = `/student/folder/${currentChatId}/chat`;
            data = { message: message };
        } else {
            showError('يرجى اختيار درس أو مجلد أولاً');
            resetSendButton();
            return;
        }
        
        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                // إعادة تحميل الرسائل
                setTimeout(() => {
                    if (currentChatType === 'general') {
                        loadGeneralChat();
                    } else if (currentChatId) {
                        const refreshEndpoint = currentChatType === 'lessons' 
                            ? `/student/lesson/${currentChatId}/chat-messages`
                            : `/student/folder/${currentChatId}/chat-messages`;
                        
                        fetch(refreshEndpoint)
                            .then(response => response.json())
                            .then(data => displayMessages(data.messages || []))
                            .catch(error => console.error('خطأ في تحديث الرسائل:', error));
                    }
                }, 500);
            } else {
                showError(data.message || 'حدث خطأ في إرسال الرسالة');
            }
        })
        .catch(error => {
            console.error('خطأ في إرسال الرسالة:', error);
            showError('حدث خطأ في إرسال الرسالة');
        })
        .finally(() => {
            resetSendButton();
        });
    });
    
    // إعادة تعيين زر الإرسال
    function resetSendButton() {
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> إرسال';
    }
    
    // بدء التحديث التلقائي
    function startAutoRefresh(endpoint) {
        clearInterval(refreshInterval);
        refreshInterval = setInterval(() => {
            fetch(endpoint)
                .then(response => response.json())
                .then(data => displayMessages(data.messages || []))
                .catch(error => console.error('خطأ في التحديث التلقائي:', error));
        }, 5000);
    }
    
    // عرض رسالة خطأ
    function showError(message) {
        chatMessages.innerHTML = `
            <div class="empty-chat">
                <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                <p style="color: #dc3545;">${message}</p>
            </div>
        `;
    }
    
    // تحميل الشات العام عند بدء التشغيل
    loadGeneralChat();
    
    // تنظيف عند مغادرة الصفحة
    window.addEventListener('beforeunload', function() {
        clearInterval(refreshInterval);
    });
});
</script>
@endsection