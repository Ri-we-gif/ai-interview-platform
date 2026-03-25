let recognition;

function startVoice(){
    recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();

    recognition.lang = "en-US";
    recognition.continuous = true;
    recognition.interimResults = true;

    let finalTranscript = "";

    recognition.onresult = function(event){
        let interimTranscript = "";

        for (let i = event.resultIndex; i < event.results.length; i++) {
            let transcript = event.results[i][0].transcript;

            if (event.results[i].isFinal) {
                finalTranscript += transcript + " ";
            } else {
                interimTranscript += transcript;
            }
        }

        document.getElementById("answerBox").value = finalTranscript + interimTranscript;
    };

    recognition.start();
}

function stopVoice(){
    if(recognition){
        recognition.stop();
    }
}

// ✅ ADD THIS
function validateAnswer(){
    let answer = document.getElementById("answerBox").value.trim();

    if(answer === ""){
        alert("Please type or speak your answer!");
        return false;
    }

    return true;
}