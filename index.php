<?php require_once "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Windows Voice Assistant</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- NAVBAR -->
 
  <div class="navbar">
    <a href="#" class="logo">Voice Assistant</a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="history.php">History</a></li>
        <li><a href="#about">About</a></li>
    </ul>
</div>


  <!-- HERO -->
  <section id="home" class="hero">
    <h1>👋 Welcome to Windows Voice Assistant</h1>
    <p>Mini project for commands, apps, and smart replies</p>
  </section>

  <div class="container">
    <!-- CHAT CARD -->
    <div class="card">
      <h2 class="heading">🎤 Windows Voice Assistant</h2>
      <p class="sub">Type a command or use the mic. Examples: <i>open notepad, open chrome, search python, joke, time, date, wikipedia India, cpu, battery</i></p>

      <div id="chat" class="chat"></div>

      <div class="row">
        <input id="cmd" type="text" placeholder="Type your command..." />
        <button id="sendBtn" class="btn">Send</button>
        <button id="micBtn" class="btn mic">🎙️ Speak</button>
      </div>
    </div>

    <!-- FEATURES -->
    <div id="features" class="card">
      <h3 class="heading">Features</h3>
      <ul>
        <li>Open apps: Notepad, File Explorer, Chrome, Calculator</li>
        <li>Search Google & YouTube</li>
        <li>Tell date & time</li>
        <li>Tell jokes (pyjokes)</li>
        <li>Wikipedia summaries</li>
        <li>System status: battery %, CPU usage</li>
        <li>Write notes to notes.txt</li>
      </ul>
    </div>

    <!-- HISTORY -->
    <div id="history" class="card">
      <h3 class="heading">Recent Commands</h3>
      <table class="table">
        <thead><tr><th>#</th><th>Command</th><th>Reply</th><th>When</th></tr></thead>
        <tbody>
        <?php
          $res = $conn->query("SELECT id, command_text, reply_text, created_at FROM history ORDER BY id DESC LIMIT 15");
          if ($res) {
            while ($row = $res->fetch_assoc()) {
              $id = (int)$row["id"];
              $cmd = htmlspecialchars($row["command_text"]);
              $rep = htmlspecialchars($row["reply_text"]);
              $when = $row["created_at"];
              echo "<tr><td>$id</td><td>$cmd</td><td>$rep</td><td>$when</td></tr>";
            }
          }
        ?>
        </tbody>
      </table>
    </div>

    <!-- ABOUT -->
    <div id="about" class="card">
      <h3 class="heading">About</h3>
      <p>This is a mini full-stack project using PHP (frontend), Python (backend assistant), and MySQL (history). The assistant also runs in voice mode locally.</p>
    </div>
  </div>

  <script>
    const chat = document.getElementById("chat");
    const cmd  = document.getElementById("cmd");
    const send = document.getElementById("sendBtn");
    const mic  = document.getElementById("micBtn");

    function addMsg(text, who="me") {
      const div = document.createElement("div");
      div.className = "msg " + (who === "me" ? "me" : "bot");
      div.textContent = text;
      chat.appendChild(div);
      chat.scrollTop = chat.scrollHeight;
    }

    async function sendCommand(text) {
      if (!text.trim()) return;
      addMsg("You: " + text, "me");
      send.disabled = true;
      try {
        const res = await fetch("run.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ command: text })
        });
        const data = await res.json();
        const reply = data.reply || "No response";
        addMsg("Assistant: " + reply.replace(/^Assistant:\s*/i, ""), "bot");

      } catch (e) {
        addMsg("Assistant: Error contacting backend.", "bot");
      } finally {
        send.disabled = false;
      }
    }

    send.addEventListener("click", () => {
      const t = cmd.value;
      cmd.value = "";
      sendCommand(t);
    });

    cmd.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        send.click();
      }
    });

    // Browser speech -> Chrome only (webkitSpeechRecognition)
    mic.addEventListener("click", () => {
      const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
      if (!SR) {
        alert("Speech recognition not supported in this browser.");
        return;
      }
      const rec = new SR();
      rec.lang = "en-IN";
      rec.interimResults = false;
      rec.maxAlternatives = 1;
      rec.onresult = (ev) => {
        const text = ev.results[0][0].transcript;
        sendCommand(text);
      };
      rec.onerror = () => alert("Mic error. Check permissions.");
      rec.start();
    });
  </script>
</body>
</html>
