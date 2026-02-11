<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot IA - SmartMedU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        header {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .chat-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .chat-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .chat-messages {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .user-message {
            background: #0d6efd;
            color: white;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 15px;
            max-width: 70%;
            margin-left: auto;
        }
        .bot-message {
            background: #e9ecef;
            color: #333;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 15px;
            max-width: 70%;
        }
        .suggestion-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .suggestion-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .btn-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-primary-custom {
            background: #0d6efd;
            border: none;
        }
        .btn-primary-custom:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 80px;
        }
        
        /* Styles pour les nouveaux messages */
        .message-bot, .message-user {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }
        
        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        @media (max-width: 768px) {
            .chat-section {
                padding: 20px;
            }
            .user-message, .bot-message {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <header class="d-flex justify-content-between align-items-center">
        <h3 class="ms-3">SmartMedU - Chatbot IA</h3>
        <nav class="me-3">
            <a href="{{ route('student.dashboard') }}" class="text-white me-3 text-decoration-none fw-bold">Tableau de Bord</a>
            <a href="{{ route('student.messages') }}" class="text-white me-3 text-decoration-none fw-bold">Messagerie</a>
            <a href="{{ route('student.chatbot') }}" class="text-white me-3 text-decoration-none fw-bold">Chatbot</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light text-primary fw-bold">Déconnexion</button>
            </form>
        </nav>
    </header>

    <main class="container">
        <section class="chat-section shadow-sm">
            <h1 class="text-center mb-5">Chatbot IA - Conseils Santé</h1>
            
            <div class="chat-container">
                <div class="chat-messages" id="chat-messages">
                    <!-- Message de bienvenue avec nouvelle structure -->
                    <div class="message-bot mb-3">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle p-2 text-white">
                                    <i class="fas fa-robot"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold text-primary">SmartMedU Bot</div>
                                <div class="bg-light rounded p-3">
                                    <p class="mb-1">Bonjour ! Je suis votre assistant médical IA. Je peux vous aider avec vos questions santé, prendre des rendez-vous, ou vous donner des conseils médicaux généraux.</p>
                                    <p class="mb-0 text-warning"><small><strong>Important :</strong> Je ne remplace pas une consultation médicale. En cas d'urgence, appelez le 15.</small></p>
                                </div>
                                <small class="text-muted">{{ now()->format('H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="chat-form" class="d-flex gap-2">
                    @csrf
                    <input type="text" 
                           id="message-input" 
                           name="message" 
                           placeholder="Posez votre question santé..." 
                           class="form-control"
                           required
                           autocomplete="off">
                    <button type="submit" 
                            id="send-button"
                            class="btn btn-primary btn-custom btn-primary-custom">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>

            <div class="mt-5">
                <h3 class="text-center mb-4">Questions suggérées :</h3>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Quels sont les conseils pour mieux dormir ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">💤</span>
                                <div>
                                    <h6 class="mb-1">Conseils pour mieux dormir</h6>
                                    <p class="text-muted mb-0 small">Améliorez la qualité de votre sommeil</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Comment gérer le stress des examens ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">🧘</span>
                                <div>
                                    <h6 class="mb-1">Gérer le stress des examens</h6>
                                    <p class="text-muted mb-0 small">Techniques de relaxation et gestion du stress</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Quelle alimentation pour rester en forme ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">🍎</span>
                                <div>
                                    <h6 class="mb-1">Alimentation équilibrée</h6>
                                    <p class="text-muted mb-0 small">Conseils nutrition pour étudiants</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Comment prendre rendez-vous avec un médecin ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">📅</span>
                                <div>
                                    <h6 class="mb-1">Prendre un rendez-vous</h6>
                                    <p class="text-muted mb-0 small">Guide pour consulter un médecin</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Quels sont les symptômes du COVID-19 ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">🤒</span>
                                <div>
                                    <h6 class="mb-1">Symptômes COVID-19</h6>
                                    <p class="text-muted mb-0 small">Reconnaître les signes d'infection</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="suggestion-card" data-message="Comment renforcer mon système immunitaire ?">
                            <div class="d-flex align-items-center">
                                <span class="fs-4 me-3">🛡️</span>
                                <div>
                                    <h6 class="mb-1">Système immunitaire</h6>
                                    <p class="text-muted mb-0 small">Conseils pour booster vos défenses</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p class="mb-0">© 2025 SmartMedU - Tous droits réservés | Contact : contact@smartmedu.tn</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const sendButton = document.getElementById('send-button');
            const chatMessages = document.getElementById('chat-messages');
            const suggestionCards = document.querySelectorAll('.suggestion-card');

            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            function addUserMessage(message) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message-user mb-3';
                messageDiv.innerHTML = `
                    <div class="d-flex align-items-start justify-content-end">
                        <div class="flex-grow-1 me-3 text-end">
                            <div class="fw-bold text-success">Vous</div>
                            <div class="bg-primary text-white rounded p-3">
                                ${message}
                            </div>
                            <small class="text-muted">${new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}</small>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="bg-success rounded-circle p-2 text-white">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                `;
                chatMessages.appendChild(messageDiv);
                scrollToBottom();
            }

            function addBotMessage(message, timestamp) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message-bot mb-3';
                messageDiv.innerHTML = `
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle p-2 text-white">
                                <i class="fas fa-robot"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-primary">SmartMedU Bot</div>
                            <div class="bg-light rounded p-3">
                                ${message.replace(/\n/g, '<br>')}
                            </div>
                            <small class="text-muted">${timestamp}</small>
                        </div>
                    </div>
                `;
                chatMessages.appendChild(messageDiv);
                scrollToBottom();
            }

            // Gestion de l'envoi du formulaire
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const message = messageInput.value.trim();
                if (!message) return;

                // Ajouter le message utilisateur
                addUserMessage(message);
                messageInput.value = '';
                
                // Désactiver le formulaire temporairement
                messageInput.disabled = true;
                sendButton.disabled = true;
                sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi...';

                try {
                    const response = await fetch('{{ route("student.chatbot.send") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json();
                    
                    if (data.response) {
                        addBotMessage(data.response, data.timestamp || new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}));
                    } else {
                        addBotMessage('Désolé, je n\'ai pas pu traiter votre demande. Veuillez réessayer.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    addBotMessage('Désolé, une erreur est survenue. Veuillez réessayer.', new Date().toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}));
                } finally {
                    // Réactiver le formulaire
                    messageInput.disabled = false;
                    sendButton.disabled = false;
                    sendButton.innerHTML = '<i class="fas fa-paper-plane"></i> Envoyer';
                    messageInput.focus();
                }
            });

            // Gestion des cartes de suggestion
            suggestionCards.forEach(card => {
                card.addEventListener('click', function() {
                    const message = this.getAttribute('data-message');
                    messageInput.value = message;
                    messageInput.focus();
                });
            });

            // Focus sur l'input au chargement
            messageInput.focus();
            scrollToBottom();
        });
    </script>
</body>
</html>