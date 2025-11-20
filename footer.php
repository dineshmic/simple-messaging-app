
  </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto-refresh messages on chat page
    document.addEventListener('DOMContentLoaded', function () {
      if (document.getElementById('chat-user-id')) {
        const userId = document.getElementById('chat-user-id').value;
        const chatBox = document.getElementById('chat-box');

        function fetchMessages() {
          fetch('api.php?action=fetch&user_id=' + userId)
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                chatBox.innerHTML = data.html;
                chatBox.scrollTop = chatBox.scrollHeight;
              }
            })
            .catch(err => console.error(err));
        }

        fetchMessages();
        setInterval(fetchMessages, 3000);

        const sendForm = document.getElementById('send-form');
        sendForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const formData = new FormData(sendForm);
          fetch('api.php?action=send', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                document.getElementById('message-text').value = '';
                fetchMessages();
              } else {
                alert(data.error || 'Failed to send');
              }
            }).catch(err => console.error(err));
        });
      }
    });
  </script>
</body>
</html>
