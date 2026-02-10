<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - PAMSIMAS</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.5/sweetalert2.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }


    body, html {
      height: 100%;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      overflow: hidden;
      position: relative;
    }


    .ocean-waves {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 35vh;
      z-index: 1;
      opacity: 0.4;
    }


    .wave-svg {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }


    .wave-path-1 {
      animation: wave-animation-1 12s cubic-bezier(0.36, 0.45, 0.63, 0.53) infinite;
      fill: rgba(255, 255, 255, 0.15);
    }


    .wave-path-2 {
      animation: wave-animation-2 15s cubic-bezier(0.36, 0.45, 0.63, 0.53) -2s infinite;
      fill: rgba(255, 255, 255, 0.1);
    }


    .wave-path-3 {
      animation: wave-animation-3 18s cubic-bezier(0.36, 0.45, 0.63, 0.53) -4s infinite;
      fill: rgba(255, 255, 255, 0.08);
    }


    @keyframes wave-animation-1 {
      0% { transform: translateX(0) translateZ(0) scaleY(1); }
      50% { transform: translateX(-25%) translateZ(0) scaleY(0.8); }
      100% { transform: translateX(-50%) translateZ(0) scaleY(1); }
    }


    @keyframes wave-animation-2 {
      0% { transform: translateX(0) translateZ(0) scaleY(1); }
      50% { transform: translateX(-30%) translateZ(0) scaleY(1.1); }
      100% { transform: translateX(-60%) translateZ(0) scaleY(1); }
    }


    @keyframes wave-animation-3 {
      0% { transform: translateX(0) translateZ(0) scaleY(1); }
      50% { transform: translateX(-20%) translateZ(0) scaleY(0.9); }
      100% { transform: translateX(-40%) translateZ(0) scaleY(1); }
    }


    .bubbles-container {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      pointer-events: none;
      overflow: hidden;
    }


    .bubble {
      position: absolute;
      bottom: -100px;
      background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.2));
      border-radius: 50%;
      opacity: 0.6;
      animation: bubbleRise 8s ease-in infinite;
      box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    }


    .bubble:nth-child(1) { width: 40px; height: 40px; left: 10%; animation-duration: 10s; animation-delay: 0s; }
    .bubble:nth-child(2) { width: 25px; height: 25px; left: 25%; animation-duration: 12s; animation-delay: 2s; }
    .bubble:nth-child(3) { width: 30px; height: 30px; left: 40%; animation-duration: 9s; animation-delay: 4s; }
    .bubble:nth-child(4) { width: 35px; height: 35px; left: 60%; animation-duration: 11s; animation-delay: 1s; }
    .bubble:nth-child(5) { width: 20px; height: 20px; left: 75%; animation-duration: 13s; animation-delay: 3s; }
    .bubble:nth-child(6) { width: 28px; height: 28px; left: 90%; animation-duration: 10s; animation-delay: 5s; }


    @keyframes bubbleRise {
      0% { bottom: -100px; opacity: 0; transform: translateX(0); }
      10% { opacity: 0.6; }
      90% { opacity: 0.3; }
      100% { bottom: 110%; opacity: 0; transform: translateX(50px); }
    }


    .water-ripple {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 120px;
      overflow: hidden;
      border-radius: 0 0 24px 24px;
      z-index: 1;
    }


    .ripple-wave {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 200%;
      height: 100%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,0 C150,100 350,0 600,50 C850,100 1050,0 1200,50 L1200,120 L0,120 Z" fill="rgba(102, 126, 234, 0.1)"/></svg>') repeat-x;
      background-size: 50% 100%;
      animation: rippleFlow 20s linear infinite;
    }


    .ripple-wave:nth-child(2) {
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,30 C200,80 400,20 600,60 C800,100 1000,30 1200,70 L1200,120 L0,120 Z" fill="rgba(116, 75, 162, 0.08)"/></svg>') repeat-x;
      background-size: 50% 100%;
      animation: rippleFlow 15s linear -5s infinite;
    }


    @keyframes rippleFlow {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }


    .particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
    }


    .particle {
      position: absolute;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 50%;
      animation: float 8s infinite linear;
    }


    .particle:nth-child(1) { width: 6px; height: 6px; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 8px; height: 8px; left: 20%; animation-delay: 2s; }
    .particle:nth-child(3) { width: 4px; height: 4px; left: 30%; animation-delay: 4s; }
    .particle:nth-child(4) { width: 10px; height: 10px; left: 50%; animation-delay: 1s; }
    .particle:nth-child(5) { width: 6px; height: 6px; left: 70%; animation-delay: 3s; }
    .particle:nth-child(6) { width: 8px; height: 8px; left: 80%; animation-delay: 5s; }
    .particle:nth-child(7) { width: 4px; height: 4px; left: 90%; animation-delay: 6s; }


    @keyframes float {
      0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
      10% { opacity: 1; }
      90% { opacity: 1; }
      100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
    }


    .login-container {
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
      position: relative;
      z-index: 2;
      padding: 20px;
    }


    .login-card {
      display: flex;
      width: 100%;
      max-width: 1000px;
      min-height: 600px;
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      animation: cardSlideUp 0.8s ease-out;
      position: relative;
    }


    @keyframes cardSlideUp {
      from { opacity: 0; transform: translateY(50px) scale(0.95); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }


    .login-form-section {
      flex: 1;
      padding: 60px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.95) 0%, rgba(249, 250, 251, 0.95) 50%, rgba(243, 244, 246, 0.95) 100%);
      position: relative;
      overflow: hidden;
    }


    .login-form-section::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(102, 126, 234, 0.03) 0%, rgba(116, 75, 162, 0.05) 50%, transparent 70%);
      animation: backgroundPulse 15s ease-in-out infinite;
    }


    @keyframes backgroundPulse {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-10%, -10%) scale(1.1); }
    }


    .form-content {
      position: relative;
      z-index: 2;
    }


    .login-title {
      font-size: 36px;
      font-weight: 700;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 8px;
      animation: textSlideIn 0.8s ease-out 0.5s both;
    }


    .login-subtitle {
      font-size: 16px;
      color: #64748b;
      margin-bottom: 40px;
      animation: textSlideIn 0.8s ease-out 0.6s both;
    }


    @keyframes textSlideIn {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }


    .alert-error {
      position: relative;
      display: flex;
      align-items: center;
      gap: 12px;
      background: #fef2f2;
      border: 2px solid #fca5a5;
      border-left: 5px solid #dc2626;
      border-radius: 12px;
      padding: 12px 16px;
      margin-bottom: 20px;
      animation: alertSlideIn 0.5s ease-out;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.1);
      max-width: 100%;
    }


    @keyframes alertSlideIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }


    .alert-error-icon {
      flex-shrink: 0;
      width: 20px;
      height: 20px;
      background: #dc2626;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 12px;
    }


    .alert-error-content {
      flex: 1;
    }


    .alert-error-title {
      font-size: 14px;
      font-weight: 700;
      color: #991b1b;
      margin: 0;
      line-height: 1.2;
    }


    .alert-error-message {
      font-size: 13px;
      color: #7f1d1d;
      line-height: 1.4;
      margin-top: 4px;
    }


    .alert-error-close {
      flex-shrink: 0;
      background: none;
      border: none;
      color: #dc2626;
      cursor: pointer;
      font-size: 16px;
      padding: 0;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: all 0.3s ease;
      position: absolute;
      top: 8px;
      right: 8px;
    }


    .alert-error-close:hover {
      background: rgba(220, 38, 38, 0.1);
      transform: rotate(90deg);
    }


    .form-group {
      position: relative;
      margin-bottom: 24px;
      animation: formFadeIn 0.8s ease-out 0.8s both;
    }


    .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #374151;
      margin-bottom: 10px;
      letter-spacing: 0.3px;
    }


    .input-wrapper {
      position: relative;
    }


    .form-control {
      width: 100%;
      padding: 16px 20px 16px 50px;
      font-size: 16px;
      border: 2px solid transparent;
      border-radius: 16px;
      background: linear-gradient(white, white) padding-box, linear-gradient(135deg, rgba(102, 126, 234, 0.3), rgba(116, 75, 162, 0.3)) border-box;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-family: inherit;
      box-shadow: 0 2px 8px rgba(102, 126, 234, 0.08);
    }

    .form-control.error {
      border: 2px solid #ef4444;
      background: linear-gradient(#fef2f2, #fef2f2) padding-box, linear-gradient(135deg, #ef4444, #dc2626) border-box;
      box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }


    .form-control:focus {
      outline: none;
      background: linear-gradient(white, white) padding-box, linear-gradient(135deg, #667eea, #764ba2) border-box;
      box-shadow: 0 4px 20px rgba(102, 126, 234, 0.25), 0 0 0 4px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
    }

    .form-control.error:focus {
      background: linear-gradient(white, white) padding-box, linear-gradient(135deg, #ef4444, #dc2626) border-box;
      box-shadow: 0 4px 20px rgba(239, 68, 68, 0.25), 0 0 0 4px rgba(239, 68, 68, 0.1);
    }


    .form-control::placeholder {
      color: #9ca3af;
    }


    .input-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: 18px;
      transition: all 0.3s ease;
    }

    .form-control.error + .input-icon {
      color: #ef4444;
    }


    .form-control:focus + .input-icon {
      color: #667eea;
      transform: translateY(-50%) scale(1.1);
    }

    .form-control.error:focus + .input-icon {
      color: #ef4444;
    }

    /* Style untuk pesan error */
    .error-message {
      display: none;
      color: #dc2626;
      font-size: 13px;
      font-weight: 500;
      margin-top: 8px;
      padding-left: 8px;
      animation: errorSlideDown 0.3s ease-out;
    }

    .error-message.show {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .error-message i {
      font-size: 12px;
    }

    @keyframes errorSlideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }


    @keyframes formFadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }


    .form-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
      animation: formFadeIn 0.8s ease-out 1s both;
      flex-wrap: wrap;
      gap: 12px;
    }


    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }


    .remember-me input[type="checkbox"] {
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #667eea;
    }


    .remember-me label {
      margin: 0;
      font-size: 14px;
      color: #64748b;
      cursor: pointer;
      font-weight: 500;
      animation: none;
    }


    .login-btn {
      width: 100%;
      padding: 18px;
      font-size: 16px;
      font-weight: 600;
      color: white;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 16px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      animation: btnFadeIn 0.8s ease-out 1.2s both;
      margin-top: 12px;
      box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
      letter-spacing: 0.5px;
    }


    .login-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }


    .login-btn:hover:not(:disabled) {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    }


    .login-btn:hover:not(:disabled)::before {
      left: 100%;
    }


    .login-btn:active:not(:disabled) {
      transform: translateY(-1px);
    }


    .login-btn:disabled {
      cursor: not-allowed;
      opacity: 0.8;
      transform: translateY(0);
    }


    .login-btn-text {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }


    .login-btn-spinner {
      display: none;
      width: 18px;
      height: 18px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-top-color: white;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }


    .login-btn.loading .login-btn-spinner {
      display: inline-block;
    }


    @keyframes spin {
      to { transform: rotate(360deg); }
    }


    @keyframes btnFadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }


    .login-visual-section {
      flex: 1;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }


    .visual-content {
      text-align: center;
      z-index: 2;
      animation: visualSlideIn 1s ease-out 0.4s both;
    }


    @keyframes visualSlideIn {
      from { opacity: 0; transform: translateX(50px) scale(0.9); }
      to { opacity: 1; transform: translateX(0) scale(1); }
    }


    .main-logo {
      width: 180px;
      height: 180px;
      background: rgba(255, 255, 255, 0.25);
      border-radius: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 30px;
      backdrop-filter: blur(15px);
      animation: logoFloat 3s ease-in-out infinite;
      border: 2px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }


    .main-logo img {
      width: 200px;
      height: 200px;
      object-fit: contain;
    }


    @keyframes logoFloat {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }


    .visual-title {
      font-size: 28px;
      font-weight: 700;
      color: white;
      margin-bottom: 16px;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }


    .visual-subtitle {
      font-size: 16px;
      color: rgba(255, 255, 255, 0.9);
      line-height: 1.6;
      max-width: 300px;
      margin: 0 auto;
    }


    .decoration {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: decorationFloat 6s ease-in-out infinite;
    }


    .decoration-1 { width: 100px; height: 100px; top: 10%; left: 10%; animation-delay: 0s; }
    .decoration-2 { width: 60px; height: 60px; top: 70%; left: 80%; animation-delay: 2s; }
    .decoration-3 { width: 80px; height: 80px; top: 20%; right: 10%; animation-delay: 4s; }


    @keyframes decorationFloat {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      33% { transform: translateY(-20px) rotate(120deg); }
      66% { transform: translateY(10px) rotate(240deg); }
    }


    .footer {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 13px;
      color: rgba(255, 255, 255, 0.7);
      animation: fadeIn 1.5s ease-out 1.5s both;
      z-index: 3;
    }


    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }


    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }


    .swal2-container {
      z-index: 9999;
    }


    @media (max-width: 768px) {
      .login-container { 
        padding: 10px;
        padding-bottom: 80px;
      }
      .login-card { 
        flex-direction: column; 
        min-height: auto; 
        max-width: 400px; 
      }
      .login-form-section { 
        padding: 40px 30px; 
      }
      .login-visual-section { 
        min-height: 200px; 
        order: -1; 
      }
      .visual-content { 
        padding: 30px; 
      }
      .main-logo { 
        width: 100px; 
        height: 100px; 
        margin-bottom: 20px; 
      }
      .main-logo img { 
        width: 60px; 
        height: 60px; 
      }
      .visual-title { 
        font-size: 24px; 
      }
      .visual-subtitle { 
        font-size: 14px; 
      }
      .login-title { 
        font-size: 28px; 
      }
      .decoration { 
        display: none; 
      }
      .alert-error { 
        padding: 10px 14px;
        font-size: 13px;
      }
      .alert-error-title { 
        font-size: 13px; 
      }
      .alert-error-message { 
        font-size: 12px; 
      }
      .alert-error-icon {
        width: 18px;
        height: 18px;
        font-size: 10px;
      }
      .alert-error-close {
        width: 18px;
        height: 18px;
        font-size: 14px;
        top: 6px;
        right: 6px;
      }
      .form-footer { 
        flex-direction: column; 
        align-items: flex-start; 
      }


      .footer {
        position: static;
        text-align: center;
        margin-top: 20px;
        padding: 15px 0;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        width: 100%;
        transform: none;
        left: auto;
        bottom: auto;
      }
    }


    @media (max-width: 480px) {
      .login-form-section { 
        padding: 30px 20px; 
      }
      .login-title { 
        font-size: 24px; 
      }
      .login-subtitle { 
        font-size: 14px; 
      }
      .form-control { 
        padding: 14px 18px 14px 45px; 
        font-size: 14px; 
      }
      .input-icon { 
        left: 15px; 
        font-size: 16px; 
      }
    }
  </style>
</head>
<body>
  <div class="ocean-waves">
    <svg class="wave-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
      <defs>
        <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 s 58 18 88 18 v44h-352z"></path>
      </defs>
      <g class="wave-path-1">
        <use href="#wave-path" x="50" y="0"></use>
      </g>
      <g class="wave-path-2">
        <use href="#wave-path" x="50" y="3"></use>
      </g>
      <g class="wave-path-3">
        <use href="#wave-path" x="50" y="6"></use>
      </g>
    </svg>
  </div>


  <div class="bubbles-container">
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
  </div>


  <div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>


  <div class="login-container">
    <div class="login-card">
      <div class="login-form-section">
        <div class="form-content">
          <h1 class="login-title">Selamat Datang</h1>
          <p class="login-subtitle">Silahkan masuk ke sistem E-PAMSIMAS untuk mengelola air bersih masyarakat</p>


          <!-- Alert Error -->
          <div class="alert-error" id="alertError" style="display: @if(session('error') || $errors->any()) block @else none @endif;">
            <div class="alert-error-icon">
              <i class="fas fa-exclamation"></i>
            </div>
            <div class="alert-error-content">
              <span class="alert-error-title">Login Gagal!</span>
              <p class="alert-error-message" id="alertMessage">
                @if(session('error'))
                  {{ session('error') }}
                @elseif($errors->any())
                  {{ $errors->first() }}
                @else
                  Username atau password yang Anda masukkan salah!
                @endif
              </p>
            </div>
            <button type="button" class="alert-error-close" onclick="closeAlert()">
              <i class="fas fa-times"></i>
            </button>
          </div>


          <form action="{{ route('post.login') }}" method="POST" id="loginForm" novalidate>
            @csrf
            
            <div class="form-group">
              <label for="username">Username <span class="sr-only">wajib diisi</span></label>
              <div class="input-wrapper">
                <input type="text" 
                       id="username"
                       name="username" 
                       class="form-control" 
                       placeholder="Masukkan username Anda"
                       value="{{ old('username') }}"
                       required 
                       autocomplete="username"
                       aria-describedby="username-error">
                <i class="fas fa-user input-icon" aria-hidden="true"></i>
              </div>
              <div class="error-message" id="username-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>Username wajib diisi</span>
              </div>
            </div>


            <div class="form-group">
              <label for="password">Kata Sandi <span class="sr-only">wajib diisi</span></label>
              <div class="input-wrapper">
                <input type="password" 
                       id="password"
                       name="password" 
                       class="form-control" 
                       placeholder="Minimal 8 Karakter"
                       required
                       minlength="8"
                       autocomplete="current-password"
                       aria-describedby="password-error">
                <i class="fas fa-lock input-icon" aria-hidden="true"></i>
              </div>
              <div class="error-message" id="password-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>Kata sandi wajib diisi (minimal 8 karakter)</span>
              </div>
            </div>


            <div class="form-footer">
              <div class="remember-me">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember">Ingat Saya</label>
              </div>
            </div>


            <button type="submit" class="login-btn" id="loginBtn">
              <span class="login-btn-text">
                <i class="fas fa-sign-in-alt"></i>
                <span id="btnText">Masuk ke Sistem</span>
              </span>
              <span class="login-btn-spinner"></span>
            </button>
          </form>
        </div>
      </div>


      <div class="login-visual-section">
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        <div class="decoration decoration-3"></div>
        
        <div class="visual-content">
          <div class="main-logo">
            <img src="{{ asset('assets/templates/user/img/fav.png') }}" alt="Logo PAMSIMAS">
          </div>
          <h2 class="visual-title">E-PAMSIMAS</h2>
          <p class="visual-subtitle">
            Inovasi Digital untuk Air Bersih Masyarakat
          </p>
        </div>


        <div class="water-ripple">
          <div class="ripple-wave"></div>
          <div class="ripple-wave"></div>
        </div>
      </div>
    </div>
  </div>


  <div class="footer">
    © 2026 E-PAMSIMAS - Desa Bagan Melibur
  </div>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.5/sweetalert2.min.js"></script>
  <script>
    function closeAlert() {
      const alert = document.getElementById('alertError');
      if (alert) {
        alert.style.animation = 'alertSlideIn 0.3s ease-out reverse';
        setTimeout(() => {
          alert.style.display = 'none';
        }, 300);
      }
    }


    window.addEventListener('DOMContentLoaded', function() {
      const alert = document.getElementById('alertError');
      if (alert && alert.style.display !== 'none') {
        setTimeout(() => {
          closeAlert();
        }, 5000);
      }
    });


    // Form validation dan interactions
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('loginForm');
      const loginBtn = document.getElementById('loginBtn');
      const btnText = document.getElementById('btnText');
      const inputs = form.querySelectorAll('input[required]');
      
      inputs.forEach(input => {
        input.addEventListener('blur', function() {
          validateField(this);
        });
        
        input.addEventListener('input', function() {
          if (this.classList.contains('error')) {
            validateField(this);
          }
        });
      });
      
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        
        inputs.forEach(input => {
          if (!validateField(input)) {
            isValid = false;
          }
        });
        
        if (isValid) {
          loginBtn.classList.add('loading');
          loginBtn.disabled = true;
          btnText.textContent = 'Memproses...';
          
          setTimeout(() => {
            form.submit();
          }, 300);
        }
      });
      
      function validateField(field) {
        const value = field.value.trim();
        const fieldId = field.id;
        const errorMessage = document.getElementById(fieldId + '-error');
        let isValid = true;
        
        field.classList.remove('error');
        if (errorMessage) {
          errorMessage.classList.remove('show');
        }
        
        if (!value) {
          showFieldError(field, errorMessage);
          isValid = false;
        } else if (field.type === 'password' && value.length < 8) {
          showFieldError(field, errorMessage);
          isValid = false;
        }
        
        if (isValid) {
          clearFieldError(field, errorMessage);
        }
        
        return isValid;
      }
      
      function showFieldError(field, errorElement) {
        field.classList.add('error');
        if (errorElement) {
          errorElement.classList.add('show');
        }
      }
      
      function clearFieldError(field, errorElement) {
        field.classList.remove('error');
        if (errorElement) {
          errorElement.classList.remove('show');
        }
      }
      
      // Password visibility toggle
      const passwordField = document.getElementById('password');
      const toggleBtn = document.createElement('button');
      toggleBtn.type = 'button';
      toggleBtn.className = 'password-toggle';
      toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
      toggleBtn.style.cssText = `
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 16px;
        padding: 5px;
        transition: color 0.3s ease;
        z-index: 10;
      `;
      
      toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const type = passwordField.type === 'password' ? 'text' : 'password';
        passwordField.type = type;
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
      });
      
      passwordField.parentNode.appendChild(toggleBtn);
    });
  </script>
</body>
</html>
