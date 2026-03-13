<div id="admin-chatbot" class="chatbot-container shadow rounded">
  <div class="chatbot-header bg-dark text-white p-2">Asistente Admin</div>
  <div id="chat-log" class="chatbot-body p-2"></div>
  <div class="chatbot-footer p-2">
    <input type="text" id="admin-chat-input" placeholder="Escribe tu mensaje..." class="form-control" />
  </div>
</div>

<button id="chatbot-toggle" class="btn btn-dark rounded-circle shadow">💬</button>

<style>
.chatbot-container {
  display: none;
  position: fixed;
  bottom: 90px;
  right: 20px;
  width: 300px;
  max-height: 400px;
  background: #f8f9fa;
  border: 1px solid #ced4da;
  z-index: 1000;
  flex-direction: column;
}
.chatbot-body {
  height: 250px;
  overflow-y: auto;
  font-size: 14px;
  background: white;
}
.chatbot-footer input {
  width: 100%;
}
</style>
