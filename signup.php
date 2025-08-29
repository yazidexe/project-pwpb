<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>V4R | Sign Up</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --brand: #44b5bd;
      --bg: #000000;
    }

    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: "Poppins", Arial, sans-serif;
    }

    /* === SPLASH === */
    #splash {
      position: fixed;
      inset: 0;
      display: grid;
      place-items: center;
      background: var(--bg);
      color: #fff;
      animation: bgshift 600ms ease 1200ms forwards;
      transition: opacity 0.6s ease;
      z-index: 9999;
    }

    #splash.fadeout { opacity: 0; }

    .splash-logo {
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-200%, -50%) rotate(-12deg) scale(1);
      font-weight: 900;
      font-size: clamp(36px, 9vw, 120px);
      color: #fff;
      animation: throw 1200ms cubic-bezier(0.2, 0.8, 0.2, 1) forwards,
                 logoFade 600ms ease 2000ms forwards;
      text-shadow: 0 4px 18px rgba(0, 0, 0, 0.5);
      user-select: none;
      z-index: 2;
    }

    .splash-brand {
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%) scale(0.7);
      margin: 0;
      letter-spacing: 0.5em;
      text-transform: lowercase;
      font-weight: 800;
      font-size: clamp(32px, 8vw, 96px);
      opacity: 0;
      z-index: 1;
      white-space: nowrap;
      animation: punch 1000ms cubic-bezier(0.2, 0.8, 0.2, 1) 2200ms forwards,
                 tracking 1400ms ease 2200ms forwards;
      text-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
    }

    .splash-flash {
      position: absolute;
      inset: 0;
      background: #fff;
      opacity: 0;
      animation: flash 400ms ease 1200ms forwards;
    }

    .splash-particle {
      position: absolute;
      width: 6px;
      height: 6px;
      background: #fff;
      border-radius: 50%;
      opacity: 0;
      animation: particle 700ms ease-out forwards;
    }

    /* === FORM === */
    #main {
      display: none;
      min-height: 100vh;
      background: url(assets/bg-signup.jpeg) no-repeat center center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .form-wrapper {
      display: flex;
      width: 80%;
      max-width: 900px;
    }

    .form-logo {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .form-logo img {
      max-width: 400px;
    }

    .form-container {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 20px;
    }

    .signin-link {
      margin-bottom: 20px;
    }

    .signin-link a {
      color: #fff;
      text-decoration: none;
      font-size: 14px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .input-group {
      position: relative;
      width: 100%;
    }

    .input-group input,
    .btn {
      width: 100%;
      padding: 18px 15px;
      font-size: 16px;
      border-radius: 5px;
      outline: none;
      transition: all 0.3s ease;
      box-sizing: border-box;
    }

    .input-group input {
      border: 2px solid transparent;
      background-color: #34a2aa;
      color: #fff;
    }

    .input-group label {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 16px;
      color: #22777e;
      pointer-events: none;
      transition: 0.3s ease;
    }

    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label {
      top: -8px;
      left: 12px;
      font-size: 12px;
      color: #22777e;
      padding: 0 4px;
      border-radius: 3px;
    }

    .input-group input:focus {
      border: 2px solid #22777e;
    }

    .btn {
      position: relative;
      overflow: hidden;
      border: 2px solid #2bb3ad;
      border-radius: 8px 8px 30px 30px;
      font-weight: bold;
      background-color: #fff;
      color: #2bb3ad;
      cursor: pointer;
      z-index: 1;
      transition: color 0.3s ease, border-color 0.3s ease;
    }

    .btn::before {
      content: "";
      position: absolute;
      top: 0;
      right: 0;
      width: 0%;
      height: 100%;
      background-color: #34a2aa;
      z-index: -1;
      transition: width 0.4s ease;
    }

    .btn:hover::before {
      width: 100%;
      left: 0;
      right: auto;
    }

    .btn:hover {
      color: #fff;
      border-color: #22777e;
    }

    /* Animations */
    @keyframes throw {
      0% { transform: translate(-200%, -50%) rotate(-12deg) scale(1); }
      68% { transform: translate(-52%, -53%) rotate(-2deg) scale(1.08); }
      82% { transform: translate(-48%, -42%) rotate(0deg) scale(0.92); }
      100% { transform: translate(-50%, -50%) rotate(0deg) scale(1); }
    }
    @keyframes logoFade { to { opacity: 0; } }
    @keyframes punch {
      0% { opacity: 0; transform: translate(-50%, -50%) scale(0.4); }
      100% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    }
    @keyframes tracking {
      0% { letter-spacing: 0.6em; }
      100% { letter-spacing: 0.12em; }
    }
    @keyframes bgshift { to { background: var(--brand); } }
    @keyframes flash {
      0% { opacity: 0; }
      20% { opacity: 0.8; }
      100% { opacity: 0; }
    }
    @keyframes particle {
      0% { opacity: 1; transform: translate(0,0) scale(1); }
      100% { opacity: 0; transform: translate(var(--x), var(--y)) scale(0.2); }
    }
  </style>
</head>
<body>
  <!-- SPLASH -->
  <div id="splash">
    <div class="splash-logo">
        <img src="assets/logo.png" width="250px">
    </div>
    <h1 class="splash-brand">welcome</h1>
    <div class="splash-flash"></div>
  </div>

  <!-- MAIN FORM -->
  <main id="main">
    <div class="form-wrapper">
      <div class="form-logo">
        <img src="assets/logo.png" alt="Logo" />
      </div>

      <div class="form-container">
        <div class="signin-link">
          <a href="signin.php">sign in</a>
        </div>

        <form action="#" method="post">
          <div class="input-group">
            <input type="email" name="email" id="email" placeholder=" " required />
            <label for="email">e-mail</label>
          </div>
          <div class="input-group">
            <input type="text" name="username" id="username" placeholder=" " required />
            <label for="username">username</label>
          </div>
          <div class="input-group">
            <input type="password" name="password" id="password" placeholder=" " required />
            <label for="password">password</label>
          </div>
          <button type="submit" class="btn">sign up</button>
        </form>
      </div>
    </div>
  </main>

  <script>
    function createParticles() {
      const splash = document.getElementById("splash");
      for (let i = 0; i < 20; i++) {
        const p = document.createElement("div");
        p.className = "splash-particle";
        const angle = Math.random() * 2 * Math.PI;
        const distance = 80 + Math.random() * 40;
        p.style.setProperty("--x", `${Math.cos(angle) * distance}px`);
        p.style.setProperty("--y", `${Math.sin(angle) * distance}px`);
        p.style.left = "50%";
        p.style.top = "50%";
        splash.appendChild(p);
        setTimeout(() => p.remove(), 800);
      }
    }

    window.addEventListener("load", function () {
      setTimeout(() => {
        createParticles();

        setTimeout(function () {
          var splash = document.getElementById("splash");
          splash.classList.add("fadeout");
          setTimeout(function () {
            splash.style.display = "none";
            document.getElementById("main").style.display = "flex";
          }, 650);
        }, 2800);
      }, 1200);
    });
  </script>
</body>
</html>
