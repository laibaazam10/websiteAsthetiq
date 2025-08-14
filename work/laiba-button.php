<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fixed Bottom Side Feedback</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

  
    .fixed-feedback-box {
      position: fixed;
      bottom: 20px;
      right: 20px;
      display: flex;
      align-items: flex-end;
      gap: 10px;
      z-index: 9999;
    }

    
    #feedbackBtn {
      background: linear-gradient(150deg, #27273d, #4C2A59, #9E4B8A);
      border-radius: 50%;
      padding: 14px;
      cursor: pointer;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
      transition: transform 0.9s ease;
    }

    #feedbackBtn:hover {
      transform: scale(1.1);
    }

   
    .message-input {
      width: 0;
      opacity: 0;
      overflow: hidden;
      transition: all 0.9s ease;
    }

    .message-input.show {
      width: 280px;
      opacity: 1;
    }

    .message-input textarea {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ccc;
      resize: none;
    }

    
    .submit-btn {
      background: linear-gradient(150deg, #27273d, #4C2A59, #9E4B8A);
      color: #fff;
      border: none;
      padding: 8px 16px;
      font-size: 14px;
      font-weight: 500;
      border-radius: 30px;
      cursor: pointer;
      margin-top: 6px;
      transition: all 0.9s ease;
    }

    .submit-btn:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
    }
    .color{
      background: linear-gradient(150deg, #27273d, #4C2A59, #9E4B8A);
    }
  </style>
</head>
<body>

  
  <div class="fixed-feedback-box">
    
    <div id="feedbackBtn">
      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="#fff">
        <path d="M9 22c-.6 0-1-.4-1-1v-3H4c-1.1 0-2-.9-2-2V4c0-1.1.9-2 
        2-2h16c1.1 0 2 .9 2 2v12c0 
        1.1-.9 2-2 2h-6.1l-3.7 
        3.7c-.2.2-.4.3-.7.3zm1-6v3.1l3.1-3.1H20V4H4v12zm6.3-10l-1.4 
        3H17v4h-4V8.8L14.3 6zm-6 
        0L8.9 9H11v4H7V8.8L8.3 6z" />
      </svg>
    </div>

    
    <div class="message-input" id="feedbackContainer">
      <textarea id="feedbackMessage" class="form-control mb-2" rows="2" placeholder="Write feedback..."></textarea>
      <button class="submit-btn" id="submitFeedbackBtn">Send</button>
    </div>
  </div>

  
  <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header color text-white">
          <h5 class="modal-title" id="confirmationModalLabel">Thank You</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Thanks for your feedback!</div>
      </div>
    </div>
  </div>

  
  <div class="modal fade" id="emptyFeedbackModal" tabindex="-1" aria-labelledby="emptyFeedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header color text-white">
          <h5 class="modal-title" id="emptyFeedbackModalLabel">Feedback Required</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Please write your feedback before submitting.</div>
      </div>
    </div>
  </div>

  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  
<script>
    document.addEventListener("DOMContentLoaded", () => {
      const feedbackBtn = document.getElementById("feedbackBtn");
      const feedbackContainer = document.getElementById("feedbackContainer");
      const feedbackMessage = document.getElementById("feedbackMessage");
      const submitBtn = document.getElementById("submitFeedbackBtn");
      const confirmationModal = new bootstrap.Modal(document.getElementById("confirmationModal"));
      const emptyFeedbackModal = new bootstrap.Modal(document.getElementById("emptyFeedbackModal"));

      
  feedbackBtn.addEventListener("mouseenter", () => {
    feedbackContainer.classList.add("show");
  });


  feedbackBtn.addEventListener("mouseleave", () => {
    setTimeout(() => {
      if (!feedbackContainer.matches(":hover")) {
        feedbackContainer.classList.remove("show");
      }
    }, 200);
  });

  feedbackContainer.addEventListener("mouseleave", () => {
    feedbackContainer.classList.remove("show");
  });


        
        submitBtn.addEventListener("click", () => {
          const message = feedbackMessage.value.trim();
          if (message === "") {
            emptyFeedbackModal.show();
          } else {
            confirmationModal.show();
            feedbackMessage.value = "";
            feedbackContainer.classList.remove("show");
          }
        });
      });
</script>

</body>
</html>
