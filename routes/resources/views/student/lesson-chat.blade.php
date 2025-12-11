@extends('student.master')
@section('title', 'دردشة الدرس - ' . $lesson->title)

@section('content')
<div class="chat-page-wrapper">
    <div class="container-fluid">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="chat-header__content">
                <h2 class="chat-header__title">دردشة الدرس: {{ $lesson->title }}</h2>
                <div class="chat-header__meta">
                    <span class="chat-header__date">
                        <i class="icon-calendar"></i>
                        تم إنشاؤها: {{ $lesson->created_at->locale('ar')->translatedFormat('d F، Y') }}
                    </span>
                    <span class="chat-header__stats">
                        <i class="icon-chat"></i>
                        <span id="messagesCount">0</span> رسالة
                    </span>
                    {{-- <a href="{{ route('student.lesson', $lesson->id) }}" class="chat-header__back">
                        <i class="icon-arrow-left"></i>
                        العودة للدرس
                    </a> --}}
                </div>
            </div>
        </div>

        <!-- Chat Container -->
        <div class="chat-container">
            <div class="chat-messages" id="chat-messages">
                <div class="no-messages" id="noMessages">
                    <i class="fas fa-comments"></i>
                    <p>لا توجد رسائل بعد. كن أول من يبدأ المحادثة!</p>
                </div>
            </div>
            
            <div class="typing-indicator" id="typingIndicator" style="display: none;">
                <div class="typing-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <span class="typing-text">يكتب...</span>
            </div>
        </div>

        <!-- Chat Input -->
        <div class="chat-input">
            <form id="message-form" class="chat-input__form">
                @csrf
                <input type="hidden" id="lesson-id" value="{{ $lesson->id }}">
                <div class="chat-input__box">
                    <input type="text" 
                           id="message-input" 
                           class="chat-input__field" 
                           placeholder="اكتب رسالتك هنا..." 
                           required
                           maxlength="500">
                    <button type="submit" class="chat-input__btn">
                        <span class="icon-send"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/*--------------------------------------------------------------
# Chat Page Styles - Full Screen Layout
--------------------------------------------------------------*/
.chat-page-wrapper {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
    padding: 0;
    margin: 0;
}

.container-fluid {
    padding: 0;
    max-width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

.chat-header {
    background: linear-gradient(135deg, var(--fistudy-base) 0%, var(--fistudy-primary) 100%);
    padding: 1rem 2rem;
    color: white;
    box-shadow: 0 2px 10px rgba(104, 126, 255, 0.2);
    flex-shrink: 0;
    position: relative;
}

.chat-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('{{ asset("assets/images/shapes/page-header-shape.png") }}') no-repeat center;
    background-size: cover;
    opacity: 0.1;
}

.chat-header__content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    position: relative;
    z-index: 2;
}

.chat-header__title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: var(--fistudy-white);
    font-family: var(--fistudy-font);
}

.chat-header__meta {
    display: flex;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.chat-header__date,
.chat-header__stats {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    opacity: 0.9;
    color: var(--fistudy-white);
}

.chat-header__back {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--fistudy-white);
    text-decoration: none;
    background: rgba(var(--fistudy-white-rgb), 0.2);
    border: 2px solid rgba(var(--fistudy-white-rgb), 0.3);
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.chat-header__back:hover {
    background: var(--fistudy-white);
    color: var(--fistudy-base);
    text-decoration: none;
    transform: translateY(-2px);
}

.chat-container {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: white;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    position: relative;
}

.chat-messages::-webkit-scrollbar {
    width: 8px;
}

.chat-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: var(--fistudy-base);
    border-radius: 10px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: var(--fistudy-primary);
}

.message {
    margin-bottom: 20px;
    animation: fadeInUp 0.4s ease-out;
}

@keyframes fadeInUp {
    from { 
        opacity: 0; 
        transform: translateY(20px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}

.message.own {
    text-align: left;
}

.message.other {
    text-align: right;
}

.message-bubble {
    display: inline-block;
    max-width: 75%;
    padding: 16px 20px;
    border-radius: 25px;
    word-wrap: break-word;
    box-shadow: 0 4px 15px rgba(var(--fistudy-black-rgb), 0.1);
    font-size: 16px;
    line-height: 1.5;
    position: relative;
}

.message.own .message-bubble {
    background: linear-gradient(135deg, var(--fistudy-base) 0%, var(--fistudy-primary) 100%);
    color: var(--fistudy-white);
    border-bottom-left-radius: 8px;
}

.message.other .message-bubble {
    background: var(--fistudy-white);
    color: var(--fistudy-black);
    border: 2px solid var(--fistudy-bdr-color);
    border-bottom-right-radius: 8px;
}

.message-bubble::before {
    content: '';
    position: absolute;
    width: 0;
    height: 0;
}

.message.own .message-bubble::before {
    bottom: 0;
    left: -8px;
    border-left: 8px solid transparent;
    border-right: 8px solid var(--fistudy-base);
    border-top: 8px solid var(--fistudy-base);
}

.message.other .message-bubble::before {
    bottom: 0;
    right: -10px;
    border-left: 8px solid var(--fistudy-bdr-color);
    border-right: 8px solid transparent;
    border-top: 8px solid var(--fistudy-bdr-color);
}

.message-info {
    font-size: 12px;
    color: var(--fistudy-gray);
    margin-top: 8px;
    font-weight: 500;
}

.message.own .message-info {
    text-align: left;
}

.message.other .message-info {
    text-align: right;
}

.no-messages {
    text-align: center;
    color: var(--fistudy-gray);
    padding: 4rem 2rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: var(--fistudy-white);
    border-radius: 15px;
    margin: 20px;
    box-shadow: 0 10px 30px rgba(var(--fistudy-black-rgb), 0.05);
}

.no-messages i {
    font-size: 4rem;
    margin-bottom: 1rem;
    color: var(--fistudy-base);
    opacity: 0.5;
}

.no-messages p {
    font-size: 1.2rem;
    margin: 0;
}

.typing-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    color: var(--fistudy-gray);
    background: rgba(var(--fistudy-base-rgb), 0.1);
    border-radius: 10px;
    margin: 10px 20px;
}

.typing-dots {
    display: flex;
    gap: 3px;
}

.typing-dots span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--fistudy-base);
    animation: typing 1.4s infinite ease-in-out;
}

.typing-dots span:nth-child(1) {
    animation-delay: -0.32s;
}

.typing-dots span:nth-child(2) {
    animation-delay: -0.16s;
}

@keyframes typing {
    0%, 80%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
    }
    40% {
        transform: scale(1);
        opacity: 1;
    }
}

.chat-input {
    background: var(--fistudy-white);
    padding: 1.5rem 2rem;
    border-top: 1px solid var(--fistudy-bdr-color);
    flex-shrink: 0;
}

.chat-input__form {
    position: relative;
    margin: 0;
}

.chat-input__box {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: #f8f9fa;
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 5px 20px rgba(var(--fistudy-black-rgb), 0.1);
    transition: all 0.3s ease;
    max-width: 1200px;
    margin: 0 auto;
}

.chat-input__box:focus-within {
    box-shadow: 0 5px 25px rgba(var(--fistudy-base-rgb), 0.2);
    transform: translateY(-2px);
    border: 2px solid var(--fistudy-base);
}

.chat-input__field {
    flex: 1;
    border: none;
    background: transparent;
    padding: 15px 20px;
    font-size: 16px;
    color: var(--fistudy-black);
    font-family: var(--fistudy-font);
    outline: none;
}

.chat-input__field::placeholder {
    color: var(--fistudy-gray);
}

.chat-input__btn {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, var(--fistudy-base) 0%, var(--fistudy-primary) 100%);
    color: var(--fistudy-white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(var(--fistudy-base-rgb), 0.3);
}

.chat-input__btn:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 20px rgba(var(--fistudy-base-rgb), 0.4);
}

.chat-input__btn:active {
    transform: translateY(0) scale(0.95);
}

/* Responsive Design */
@media (max-width: 768px) {
    .chat-header {
        padding: 1rem;
    }
    
    .chat-header__content {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .chat-header__title {
        font-size: 1.2rem;
    }
    
    .chat-header__meta {
        gap: 1rem;
        font-size: 0.8rem;
    }
    
    .chat-messages {
        padding: 1rem;
    }
    
    .message-bubble {
        max-width: 85%;
        padding: 12px 16px;
        font-size: 14px;
    }
    
    .chat-input {
        padding: 1rem;
    }
    
    .chat-input__box {
        padding: 0.25rem;
    }
    
    .chat-input__field {
        padding: 12px 16px;
        font-size: 14px;
    }
    
    .chat-input__btn {
        width: 45px;
        height: 45px;
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .chat-header__title {
        font-size: 1rem;
    }
    
    .chat-header__meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .message-bubble {
        max-width: 90%;
    }
    
    .chat-input__field {
        font-size: 0.8rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('chat-messages');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    const lessonId = document.getElementById('lesson-id').value;
    
    let isLoading = false;

    // Load messages
    function loadMessages() {
        if (isLoading) return;
        isLoading = true;

        fetch(`/student/lesson/${lessonId}/chat/messages`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayMessages(data.messages);
                } else {
                    showError('خطأ في تحميل الرسائل');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('خطأ في الاتصال');
            })
            .finally(() => {
                isLoading = false;
            });
    }

    // Display messages
    function displayMessages(messages) {
        if (messages.length === 0) {
            messagesContainer.innerHTML = '<div class="no-messages">لا توجد رسائل في هذا الدرس بعد. ابدأ المحادثة!</div>';
            return;
        }

        const currentUserId = {{ auth('student')->id() }};
        let html = '';

        messages.forEach(message => {
            const isOwn = message.user_id == currentUserId;
            const messageClass = isOwn ? 'own' : 'other';
            
            html += `
                <div class="message ${messageClass}">
                    <div class="message-bubble">
                        ${escapeHtml(message.message)}
                    </div>
                    <div class="message-info">
                        ${message.user.name} • ${formatDate(message.created_at)}
                    </div>
                </div>
            `;
        });

        messagesContainer.innerHTML = html;
        scrollToBottom();
    }

    // Send message
    messageForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;

        const submitBtn = messageForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
        submitBtn.disabled = true;

        fetch(`/student/lesson/${lessonId}/chat/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';
                loadMessages();
                showSuccess('تم إرسال الرسالة بنجاح');
            } else {
                showError(data.message || 'حدث خطأ في إرسال الرسالة');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('حدث خطأ في إرسال الرسالة');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });

    // Utility functions
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('ar-EG', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function showSuccess(message) {
        // You can implement a toast notification here
        console.log('Success:', message);
    }

    function showError(message) {
        // You can implement a toast notification here
        console.error('Error:', message);
        alert(message);
    }

    // Auto-refresh messages every 3 seconds
    setInterval(loadMessages, 3000);

    // Initial load
    loadMessages();

    // Focus on message input
    messageInput.focus();
});
</script>
@endsection