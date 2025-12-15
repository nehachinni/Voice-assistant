import os
import sys
import time
import subprocess
import psutil
import datetime
import pyjokes
import wikipedia
import win32gui
import win32con
import win32com.client
import webbrowser
from bs4 import BeautifulSoup
import warnings

# Suppress wikipedia parser warning
warnings.filterwarnings("ignore", category=UserWarning, module="wikipedia")

# Force UTF-8 output (fixes UnicodeEncodeError in Windows console)
sys.stdout.reconfigure(encoding='utf-8')

# Initialize speaker and shell
speaker = win32com.client.Dispatch("SAPI.SpVoice")
shell = win32com.client.Dispatch("WScript.Shell")

# ---------- Function to bring app to front ----------
def bring_to_front(window_title):
    try:
        hwnd = win32gui.FindWindow(None, window_title)
        if hwnd:
            # Restore if minimized
            win32gui.ShowWindow(hwnd, win32con.SW_RESTORE)

            # Simulate ALT press to allow SetForegroundWindow
            shell.SendKeys('%')  # ALT key
            time.sleep(0.2)

            # Force focus
            win32gui.SetForegroundWindow(hwnd)
    except Exception as e:
        print(f"Error bringing window to front: {e}")



# ---------- Function to handle commands ----------
def handle_command(user_command):
    user_command = user_command.lower()
    response = "Sorry, I didn't understand that command."

    # --- Open Apps ---
    if "notepad" in user_command:
        subprocess.Popen("notepad.exe")
        time.sleep(1)
        bring_to_front("Notepad")
        response = "Opened Notepad"

    elif "calculator" in user_command:
        subprocess.Popen("calc.exe")
        time.sleep(1)
        bring_to_front("Calculator")
        response = "Opened Calculator"

    elif "chrome" in user_command:
        subprocess.Popen("start chrome", shell=True)
        time.sleep(2)
        bring_to_front("Chrome")
        response = "Opened Chrome"

    elif "explorer" in user_command or "file" in user_command:
        subprocess.Popen("explorer")
        time.sleep(1)
        bring_to_front("File Explorer")
        response = "Opened File Explorer"

    # --- Google Search ---
    elif "search google" in user_command:
        query = user_command.replace("search google", "").strip()
        if query:
            url = f"https://www.google.com/search?q={query}"
            response = f"Searched Google for {query}"
        else:
            url = "https://www.google.com"
            response = "Opened Google"
        webbrowser.open(url)

    # --- YouTube Search ---
    elif "search youtube" in user_command:
        query = user_command.replace("search youtube", "").strip()
        if query:
            url = f"https://www.youtube.com/results?search_query={query}"
            response = f"Searched YouTube for {query}"
        else:
            url = "https://www.youtube.com"
            response = "Opened YouTube"
        webbrowser.open(url)

    # --- Date & Time ---
    elif "date" in user_command:
        today = datetime.date.today().strftime("%d %B %Y")
        response = f"Today's date is {today}"

    elif "time" in user_command:
        now = datetime.datetime.now().strftime("%I:%M %p")
        response = f"The time is {now}"

    # --- Jokes ---
    elif "joke" in user_command or "jokes" in user_command:
        joke = pyjokes.get_joke()
        response = joke

    # --- Wikipedia ---
    elif "wikipedia" in user_command:
        topic = user_command.replace("wikipedia", "").strip()
        if topic:
            try:
                wikipedia.set_lang("en")
                results = wikipedia.search(topic)
                if results:
                    summary = wikipedia.summary(
                        results[0], sentences=2, auto_suggest=False, redirect=True
                    )
                    response = summary
                else:
                    response = f"Sorry, I couldn't find anything on Wikipedia about {topic}."
            except Exception as e:
                response = f"Sorry, I couldn't fetch Wikipedia results for {topic}."
        else:
            response = "Please say a topic to search on Wikipedia."

    # --- Battery Status ---
    elif "battery" in user_command:
        battery = psutil.sensors_battery()
        if battery:
            response = f"Battery is at {battery.percent}%"
        else:
            response = "Couldn't fetch battery status."

    # --- CPU Usage ---
    elif "cpu" in user_command:
        cpu = psutil.cpu_percent(interval=1)
        response = f"Current CPU usage is {cpu}%"

    # --- Notes ---
    elif "note" in user_command or "write note" in user_command:
        note = user_command.replace("note", "").replace("write", "").strip()
        if note:
            with open("notes.txt", "a", encoding="utf-8") as f:
                f.write(note + "\n")
            response = "Note saved."
        else:
            response = "Please say the note content."

    # --- Default ---
    else:
        response = "Sorry, I didn't understand that command."

    # Print safely in UTF-8
    print(f"Assistant: {response}")
    speaker.Speak(response)

# ---------- MAIN ----------
if __name__ == "__main__":
    if len(sys.argv) > 1:
        command = " ".join(sys.argv[1:])
        handle_command(command)
    else:
        while True:
            user_command = input("You: ")
            if user_command.lower() in ["quit", "exit", "bye"]:
                print("Assistant: Goodbye!")
                speaker.Speak("Goodbye!")
                break
            handle_command(user_command)
