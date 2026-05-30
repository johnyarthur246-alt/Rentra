<?php
require_once 'includes/db.php';
/** @var PDO $pdo */
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$active_user_id = $_GET['user_id'] ?? 0;

// Fetch all conversations
$stmt_convs = $pdo->prepare("
    SELECT DISTINCT 
        u.id, u.name, u.profile_photo, u.email, u.phone,
        (SELECT content FROM messages 
         WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
         ORDER BY created_at DESC LIMIT 1) as last_msg,
        (SELECT created_at FROM messages 
         WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
         ORDER BY created_at DESC LIMIT 1) as last_time
    FROM users u
    JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id)
    WHERE (m.sender_id = ? OR m.receiver_id = ?) AND u.id != ?
    ORDER BY last_time DESC
");
$stmt_convs->execute([$current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id, $current_user_id]);
$conversations = $stmt_convs->fetchAll();

// If we are starting a new chat with someone not in the list yet
if ($active_user_id && !array_filter($conversations, fn($c) => $c['id'] == $active_user_id)) {
    $stmt_new = $pdo->prepare("SELECT id, name, profile_photo, email, phone FROM users WHERE id = ?");
    $stmt_new->execute([$active_user_id]);
    $new_contact = $stmt_new->fetch();
    if ($new_contact) {
        array_unshift($conversations, [
            'id' => $new_contact['id'],
            'name' => $new_contact['name'],
            'profile_photo' => $new_contact['profile_photo'],
            'email' => $new_contact['email'],
            'phone' => $new_contact['phone'],
            'last_msg' => 'Start a new conversation',
            'last_time' => date('Y-m-d H:i:s')
        ]);
    }
}

// Default active user if none specified
if (!$active_user_id && !empty($conversations)) {
    $active_user_id = $conversations[0]['id'];
}

$active_contact = null;
$conv_status = 'open';
if ($active_user_id) {
    foreach ($conversations as $c) {
        if ($c['id'] == $active_user_id) {
            $active_contact = $c;
            break;
        }
    }
    
    // Fetch conversation status
    $user1 = min($current_user_id, $active_user_id);
    $user2 = max($current_user_id, $active_user_id);
    $stmt_stat = $pdo->prepare("SELECT status FROM conversation_status WHERE user1_id = ? AND user2_id = ?");
    $stmt_stat->execute([$user1, $user2]);
    $stat = $stmt_stat->fetch();
    if ($stat) {
        $conv_status = $stat['status'];
    }
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/chat.css">

<div style="max-width: 100%; margin: 0; padding: 0;">
    <div class="chat-layout" style="height: calc(100vh - 120px); height: calc(100dvh - 120px);">
        <!-- Left Sidebar -->
        <aside class="chat-sidebar">
            <div class="chat-sidebar-header">
                <div class="search-input-wrapper">
                    <i data-lucide="search"></i>
                    <input type="text" id="search-contact" placeholder="Search by contact">
                </div>
                <div class="filter-buttons">
                    <button>Open <i data-lucide="chevron-down" style="width: 14px;"></i></button>
                    <button>Newest <i data-lucide="chevron-down" style="width: 14px;"></i></button>
                </div>
            </div>
            <div class="conversation-list scroll-touch">
                <?php if (empty($conversations)): ?>
                    <p style="text-align: center; color: var(--color-text-muted); margin-top: 24px; font-size: 14px;">No messages yet.</p>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <a href="chat.php?user_id=<?= $conv['id'] ?>" class="conversation-item <?= $active_user_id == $conv['id'] ? 'active' : '' ?>">
                            <?php if ($conv['profile_photo']): ?>
                                <img src="<?= htmlspecialchars($conv['profile_photo']) ?>" class="avatar-img" style="width: 40px; height: 40px;">
                            <?php else: ?>
                                <div class="avatar" style="width: 40px; height: 40px; font-size: 14px;"><?= strtoupper(substr($conv['name'], 0, 2)) ?></div>
                            <?php endif; ?>
                            <div class="conversation-info">
                                <div class="conv-name">
                                    <?= htmlspecialchars($conv['name']) ?> 
                                    <span class="conv-time">
                                        <?= date('M d', strtotime($conv['last_time'])) ?>
                                    </span>
                                </div>
                                <div class="conv-preview"><?= htmlspecialchars($conv['last_msg']) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>
        
        <!-- Main Chat Area -->
        <main class="chat-main">
            <?php if ($active_contact): ?>
                <div class="chat-header">
                    <div class="chat-header-user">
                        <a href="chat.php" style="display: none;" id="back-btn"><i data-lucide="arrow-left" style="width: 18px;"></i></a>
                        <?php if ($active_contact['profile_photo']): ?>
                            <img src="<?= htmlspecialchars($active_contact['profile_photo']) ?>" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <div class="avatar" style="width: 24px; height: 24px; font-size: 10px;"><?= strtoupper(substr($active_contact['name'], 0, 2)) ?></div>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($active_contact['name']) ?></span>
                        <i data-lucide="chevron-down" style="width: 16px; color: var(--color-text-muted); cursor: pointer;"></i>
                    </div>
                    <div class="chat-header-actions">
                        <i data-lucide="bot" class="icon-btn" style="width: 20px;"></i>
                        <i data-lucide="clock" class="icon-btn" style="width: 20px;"></i>
                        <button class="close-btn" id="close-conv-btn" data-status="<?= $conv_status ?>">
                            <?= $conv_status === 'closed' ? 'Reopen Conversation' : 'Close Conversation' ?> 
                            <i data-lucide="chevron-down" style="width: 14px;"></i>
                        </button>
                    </div>
                </div>
                
                <div class="chat-messages scroll-touch" id="message-container">
                    <!-- Messages loaded via JS -->
                    <div style="text-align: center; color: var(--color-text-muted); margin-top: 20px; font-size: 14px;">Loading messages...</div>
                </div>
                
                <div class="chat-input-area">
                    <div class="input-tabs">
                        <div class="input-tab active" id="tab-respond">Respond</div>
                        <div class="input-tab" id="tab-comment">Comment</div>
                    </div>
                    <form id="chat-form" style="display: flex; flex-direction: column;">
                        <input type="hidden" id="receiver_id" value="<?= $active_user_id ?>">
                        <input type="file" id="chat-file-input" style="display: none;">
                        
                        <div id="file-preview-container" style="display: none; padding: 8px; background: #f1f5f9; border-radius: 8px; margin-bottom: 8px; align-items: center; gap: 10px; position: relative;">
                            <div id="file-preview-content" style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #475569;"></div>
                            <button type="button" id="remove-file" style="margin-left: auto; border: none; background: transparent; color: #ef4444; cursor: pointer; font-size: 18px;">&times;</button>
                        </div>

                        <textarea id="message-input" class="chat-textarea" placeholder="Message <?= htmlspecialchars($active_contact['name']) ?>" required></textarea>
                        <div class="input-actions">
                            <div class="input-tools">
                                <i data-lucide="smile" id="tool-emoji"></i>
                                <i data-lucide="paperclip" id="tool-file"></i>
                                <i data-lucide="image" id="tool-image"></i>
                                <i data-lucide="file-text" id="tool-doc"></i>
                                <i data-lucide="mic" id="tool-mic"></i>
                            </div>
                            <button type="submit" class="btn-send"><i data-lucide="send" style="width: 14px;"></i></button>
                        </div>
                    </form>
                    
                    <form id="note-form" style="display: none; flex-direction: column;">
                        <textarea id="note-input" class="chat-textarea" placeholder="Type a private note about <?= htmlspecialchars($active_contact['name']) ?>... Note: This is only visible to you." style="background-color: #fefce8; border-color: #fde047;" required></textarea>
                        <div class="input-actions" style="justify-content: flex-end;">
                            <button type="submit" class="btn-send" style="background: #eab308; width: auto; padding: 0 16px; font-weight: 500;">Save Note</button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--color-text-muted);">
                    <i data-lucide="message-square" style="width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 15px;">Select a conversation to start chatting</p>
                </div>
            <?php endif; ?>
        </main>

        <!-- Right Sidebar (Details) -->
        <?php if ($active_contact): ?>
        <aside class="chat-details scroll-touch">
            <div class="details-profile">
                <?php if ($active_contact['profile_photo']): ?>
                    <img src="<?= htmlspecialchars($active_contact['profile_photo']) ?>" class="details-avatar">
                <?php else: ?>
                    <div class="avatar details-avatar" style="margin: 0 auto 12px; font-size: 24px; display: flex; align-items: center; justify-content: center;"><?= strtoupper(substr($active_contact['name'], 0, 2)) ?></div>
                <?php endif; ?>
                <div class="details-name"><?= htmlspecialchars($active_contact['name']) ?> <i data-lucide="check" style="width: 16px; color: #10b981;"></i></div>
                <div class="details-id">ID: <?= $active_contact['id'] ?></div>
                <div class="details-socials">
                    <?php if (!empty($active_contact['phone'])): ?>
                        <a href="tel:<?= htmlspecialchars($active_contact['phone']) ?>" class="social-icon whatsapp" style="text-decoration: none;"><i data-lucide="phone" style="width: 14px;"></i></a>
                    <?php else: ?>
                        <div class="social-icon whatsapp" style="opacity: 0.5; cursor: not-allowed;"><i data-lucide="phone" style="width: 14px;"></i></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($active_contact['email'])): ?>
                        <a href="mailto:<?= htmlspecialchars($active_contact['email']) ?>" class="social-icon email" style="text-decoration: none;"><i data-lucide="mail" style="width: 14px;"></i></a>
                    <?php else: ?>
                        <div class="social-icon email" style="opacity: 0.5; cursor: not-allowed;"><i data-lucide="mail" style="width: 14px;"></i></div>
                    <?php endif; ?>
                    
                    <div class="social-icon twitter"><i data-lucide="twitter" style="width: 14px;"></i></div>
                </div>
            </div>

            <div class="details-tabs">
                <div class="details-tab active" data-target="info-details">Details</div>
                <div class="details-tab" data-target="info-activity">Activity</div>
                <div class="details-tab" data-target="info-channels">Channels <span style="background:#fef08a;color:#854d0e;border-radius:50%;padding:2px 6px;font-size:10px;margin-left:4px;">1</span></div>
            </div>

            <div class="details-info-section" id="info-details">
                <div class="info-item">
                    <div class="label">Phone Number</div>
                    <div class="val"><?= htmlspecialchars($active_contact['phone'] ?? 'Not provided') ?></div>
                </div>
                <div class="info-item" style="border-bottom: 1px solid var(--color-border); padding-bottom: 16px;">
                    <div class="label">Email Address</div>
                    <div class="val" style="color: <?= empty($active_contact['email']) ? '#94a3b8' : '#334155' ?>; font-size: 13px;">
                        <?= htmlspecialchars($active_contact['email'] ?: 'Add Email Address') ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="label">Country</div>
                    <div class="val">Ghana <i data-lucide="chevron-down" style="width: 16px; color: #94a3b8;"></i></div>
                </div>
                <div class="info-item">
                    <div class="label">Language</div>
                    <div class="val">English (United States) <i data-lucide="chevron-down" style="width: 16px; color: #94a3b8;"></i></div>
                </div>
                <div class="info-item">
                    <div class="label">Last Seen</div>
                    <div class="val"><?= date('M d, H:i', strtotime($active_contact['last_time'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="label">Lifecycle Stage</div>
                    <div class="val">Lead <i data-lucide="chevron-down" style="width: 16px; color: #94a3b8;"></i></div>
                </div>
            </div>
            
            <div class="details-info-section" id="info-activity" style="display: none;">
                <div id="activity-list" style="display: flex; flex-direction: column; gap: 16px; padding-top: 8px;">
                    <p style="text-align: center; color: var(--color-text-muted); font-size: 13px;">Loading activity...</p>
                </div>
            </div>
            
            <div class="details-info-section" id="info-channels" style="display: none; align-items: center; justify-content: center; color: var(--color-text-muted); padding: 40px 0;">
                <i data-lucide="smartphone" style="width: 32px; height: 32px; margin-bottom: 12px; opacity: 0.5;"></i>
                <p>1 Active Channel (Web)</p>
            </div>
        </aside>
        <?php endif; ?>
    </div>
</div>

<script>
const activeUserId = <?= json_encode($active_user_id) ?>;
const currentUserId = <?= json_encode($current_user_id) ?>;
const activeContactName = <?= json_encode($active_contact ? $active_contact['name'] : '') ?>;
const activeContactPhoto = <?= json_encode($active_contact ? $active_contact['profile_photo'] : '') ?>;
const activeContactInitials = activeContactName ? activeContactName.substring(0, 2).toUpperCase() : '';

if (activeUserId) {
    const messageContainer = document.getElementById('message-container');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function fetchMessages() {
        fetch(`api_chat.php?action=fetch&user_id=${activeUserId}`)
            .then(res => res.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.error) throw new Error(data.error);
                    if (!data.messages) return;
                    
                    const atBottom = messageContainer.scrollHeight - messageContainer.scrollTop <= messageContainer.clientHeight + 50;
                    const currentMsgCount = messageContainer.querySelectorAll('.message').length;
                    const newMsgCount = data.messages.length;
                    
                    if (newMsgCount === 0) {
                        messageContainer.innerHTML = '<div style="text-align: center; color: var(--color-text-muted); margin-top: 20px; font-size: 14px;">No messages yet. Start the conversation!</div>';
                        return;
                    }

                    let html = '';
                    data.messages.forEach(msg => {
                        const isMine = msg.sender_id == currentUserId;
                        if (msg.is_note == 1 && !isMine) return; // Skip notes from others
                        
                        let avatarHtml = '';
                        if (!isMine) {
                            if (activeContactPhoto) {
                                avatarHtml = `<img src="${activeContactPhoto}" class="message-avatar">`;
                            } else {
                                avatarHtml = `<div class="message-avatar" style="display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;background:#e2e8f0;">${activeContactInitials}</div>`;
                            }
                        }

                        let fileHtml = '';
                        if (msg.file_path) {
                            if (msg.file_type && msg.file_type.startsWith('image/')) {
                                fileHtml = `<div style="margin-bottom: 8px;"><img src="${msg.file_path}" style="max-width: 100%; border-radius: 8px; display: block; cursor: pointer;" onclick="window.open('${msg.file_path}', '_blank')"></div>`;
                            } else if (msg.file_type && (msg.file_type.startsWith('audio/') || msg.file_path.endsWith('.webm') || msg.file_path.endsWith('.mp3'))) {
                                fileHtml = `<div style="margin-bottom: 8px;"><audio src="${msg.file_path}" controls style="max-width: 200px; height: 32px;"></audio></div>`;
                            } else {
                                fileHtml = `<div style="margin-bottom: 8px;"><a href="${msg.file_path}" target="_blank" style="display: flex; align-items: center; gap: 8px; padding: 8px; background: rgba(0,0,0,0.05); border-radius: 6px; text-decoration: none; color: inherit; font-size: 13px;">
                                    <i data-lucide="file" style="width: 16px;"></i>
                                    <span>Download Attachment</span>
                                </a></div>`;
                            }
                        }

                        html += `
                            <div class="message ${isMine ? 'message-mine' : 'message-other'} ${msg.is_note == 1 ? 'message-note' : ''}">
                                ${avatarHtml}
                                <div>
                                    <div class="bubble">
                                        ${msg.is_note == 1 ? '<div style="font-size: 11px; font-weight: 700; color: #854d0e; margin-bottom: 4px; text-transform: uppercase;">Private Note</div>' : ''}
                                        ${fileHtml}
                                        ${escapeHtml(msg.content)}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    const oldHtml = messageContainer.innerHTML;
                    messageContainer.innerHTML = html;
                    lucide.createIcons(); // Initialize icons for new messages

                    // Always scroll to bottom for new messages
                    setTimeout(() => {
                        messageContainer.scrollTop = 0;
                    }, 50);
                } catch (e) {
                    console.error('Chat parsing error:', e, text);
                    // If it's the first load, show an error
                    if (messageContainer.innerHTML.includes('Loading messages...')) {
                        messageContainer.innerHTML = '<div style="text-align: center; color: #ef4444; margin-top: 20px; font-size: 14px;">Error loading messages. Please check your connection.</div>';
                    }
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                if (messageContainer.innerHTML.includes('Loading messages...')) {
                    messageContainer.innerHTML = '<div style="text-align: center; color: #ef4444; margin-top: 20px; font-size: 14px;">Server error. Please try again.</div>';
                }
            });
    }

    // Chat Tools Functionality
    const fileInput = document.getElementById('chat-file-input');
    const toolFile = document.getElementById('tool-file');
    const toolImage = document.getElementById('tool-image');
    const toolDoc = document.getElementById('tool-doc');
    const toolEmoji = document.getElementById('tool-emoji');
    const toolMic = document.getElementById('tool-mic');
    const previewContainer = document.getElementById('file-preview-container');
    const previewContent = document.getElementById('file-preview-content');
    const removeFileBtn = document.getElementById('remove-file');

    [toolFile, toolImage, toolDoc].forEach(tool => {
        if (tool) {
            tool.addEventListener('click', () => fileInput.click());
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            previewContainer.style.display = 'flex';
            previewContent.innerHTML = `<i data-lucide="file-text"></i> <span>${file.name}</span>`;
            lucide.createIcons();
            messageInput.removeAttribute('required'); // Allow sending file without text
        }
    });

    removeFileBtn.addEventListener('click', () => {
        fileInput.value = '';
        previewContainer.style.display = 'none';
        messageInput.setAttribute('required', 'required');
    });

    // Simple Emoji Toggle
    toolEmoji.addEventListener('click', () => {
        const emojis = ['😊', '👍', '👋', '❤️', '🙌', '✨', '🏠', '🔑'];
        const emoji = emojis[Math.floor(Math.random() * emojis.length)];
        messageInput.value += emoji;
        messageInput.focus();
    });

    // Mic Recording Logic
    let mediaRecorder;
    let audioChunks = [];
    let isRecording = false;

    toolMic.addEventListener('click', async () => {
        if (!isRecording) {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mediaRecorder = new MediaRecorder(stream);
                audioChunks = [];

                mediaRecorder.ondataavailable = (event) => {
                    audioChunks.push(event.data);
                };

                mediaRecorder.onstop = () => {
                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const audioFile = new File([audioBlob], 'voice_message.webm', { type: 'audio/webm' });
                    
                    // Put in preview
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(audioFile);
                    fileInput.files = dataTransfer.files;
                    
                    previewContainer.style.display = 'flex';
                    previewContent.innerHTML = `<i data-lucide="mic"></i> <span>Voice Message (${Math.round(audioBlob.size/1024)} KB)</span>`;
                    lucide.createIcons();
                    messageInput.removeAttribute('required');
                    
                    // Stop all tracks to release the mic
                    stream.getTracks().forEach(track => track.stop());
                };

                mediaRecorder.start();
                isRecording = true;
                toolMic.style.color = '#ef4444';
                toolMic.classList.add('recording-pulse');
                messageInput.placeholder = "Recording... Click mic again to stop";
            } catch (err) {
                console.error("Mic access error:", err);
                alert("Could not access microphone. Please ensure you have given permission.");
            }
        } else {
            mediaRecorder.stop();
            isRecording = false;
            toolMic.style.color = '';
            toolMic.classList.remove('recording-pulse');
            messageInput.placeholder = "Message " + activeContactName;
        }
    });

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const content = messageInput.value.trim();
        const file = fileInput.files[0];
        
        if (!content && !file) return;

        const formData = new FormData();
        formData.append('receiver_id', activeUserId);
        formData.append('content', content);
        if (file) {
            formData.append('file', file);
        }

        // Reset UI
        messageInput.value = '';
        fileInput.value = '';
        previewContainer.style.display = 'none';
        messageInput.setAttribute('required', 'required');
        
        fetch('api_chat.php?action=send', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                fetchMessages();
            } else {
                alert(data.error || 'Failed to send message');
            }
        });
    });

    // Handle enter key to submit chat
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });

    // Note / Comment form handling
    const tabRespond = document.getElementById('tab-respond');
    const tabComment = document.getElementById('tab-comment');
    const noteForm = document.getElementById('note-form');
    const noteInput = document.getElementById('note-input');

    if (tabRespond && tabComment) {
        tabRespond.addEventListener('click', () => {
            tabRespond.classList.add('active');
            tabComment.classList.remove('active');
            chatForm.style.display = 'flex';
            noteForm.style.display = 'none';
        });
        
        tabComment.addEventListener('click', () => {
            tabComment.classList.add('active');
            tabRespond.classList.remove('active');
            noteForm.style.display = 'flex';
            chatForm.style.display = 'none';
            noteInput.focus();
        });
    }

    if (noteForm) {
        noteForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const content = noteInput.value.trim();
            if (!content) return;

            const formData = new FormData();
            formData.append('receiver_id', activeUserId);
            formData.append('content', content);
            formData.append('is_note', '1');

            noteInput.value = '';
            
            fetch('api_chat.php?action=send', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchMessages();
                    tabRespond.click();
                } else {
                    alert(data.error || 'Failed to save note');
                }
            });
        });
    }

    // Toggle Conversation Status
    const closeBtn = document.getElementById('close-conv-btn');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            const currentStatus = closeBtn.getAttribute('data-status');
            const newStatus = currentStatus === 'closed' ? 'open' : 'closed';
            
            const formData = new FormData();
            formData.append('user_id', activeUserId);
            formData.append('status', newStatus);

            fetch('api_chat.php?action=toggle_status', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    }

    // Consolidated Sidebar Tabs
    const detailsTabs = document.querySelectorAll('.details-tab');
    const infoSections = document.querySelectorAll('.details-info-section');

    detailsTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            detailsTabs.forEach(t => t.classList.remove('active'));
            infoSections.forEach(s => s.style.display = 'none');
            
            tab.classList.add('active');
            const targetId = tab.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                targetSection.style.display = (targetId === 'info-details') ? 'flex' : 'block';
                if (targetId === 'info-activity') {
                    loadActivity();
                }
            }
        });
    });

    function loadActivity() {
        const activityList = document.getElementById('activity-list');
        if (!activityList) return;

        fetch(`api_chat.php?action=fetch&user_id=${activeUserId}`)
            .then(res => res.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    let html = '';
                    data.messages.slice(-5).reverse().forEach(msg => {
                        const date = new Date(msg.created_at).toLocaleDateString('en-US', {month: 'short', day: 'numeric'});
                        const time = new Date(msg.created_at).toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'});
                        html += `
                            <div style="display: flex; gap: 12px; align-items: flex-start; margin-bottom: 12px;">
                                <div style="width: 8px; height: 8px; border-radius: 50%; background: #3b82f6; margin-top: 6px; flex-shrink: 0;"></div>
                                <div>
                                    <p style="margin: 0; font-size: 13px; font-weight: 500; color: #334155;">Message Exchanged</p>
                                    <p style="margin: 2px 0 0; font-size: 11px; color: #64748b;">${date} at ${time}</p>
                                </div>
                            </div>
                        `;
                    });
                    activityList.innerHTML = html;
                } else {
                    activityList.innerHTML = '<p style="text-align: center; color: var(--color-text-muted); font-size: 13px;">No recent activity found.</p>';
                }
            });
    }

    // Initial fetch
    fetchMessages();
    setInterval(fetchMessages, 3000);
}

// Search functionality
const searchInput = document.getElementById('search-contact');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const items = document.querySelectorAll('.conversation-item');
        items.forEach(item => {
            const nameElem = item.querySelector('.conv-name');
            if (nameElem) {
                const nameText = Array.from(nameElem.childNodes)
                    .filter(node => node.nodeType === Node.TEXT_NODE)
                    .map(node => node.textContent)
                    .join('').trim().toLowerCase();
                item.style.display = nameText.includes(term) ? 'flex' : 'none';
            }
        });
    });
}

if (window.innerWidth <= 768 && activeUserId) {
    const bbtn = document.getElementById('back-btn');
    if (bbtn) bbtn.style.display = 'block';
}
</script>

<?php include 'includes/footer.php'; ?>
