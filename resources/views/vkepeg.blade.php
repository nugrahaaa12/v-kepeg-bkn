<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Unity Web Player | Pameran_Virtual_Production</title>
    
    <link rel="shortcut icon" href="{{ asset('TemplateData/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('TemplateData/style.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #231f20;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #unity-container {
            width: 100% !important;
            height: 100% !important;
            position: absolute;
            top: 0;
            left: 0;
        }
        #unity-canvas {
            width: 100% !important;
            height: 100% !important;
        }
        #unity-footer {
            display: none !important;
        }

        #chat-widget {
            position: absolute;
            bottom: 30px;
            right: 30px;
            width: 380px; 
            height: 550px; 
            z-index: 9999;
            display: none; 
            flex-direction: column;
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .chat-header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            padding: 15px 20px;
            font-weight: bold;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .chat-header .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .chat-header .close-btn:hover {
            transform: scale(1.1);
        }

        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
        }
        
        .message {
            max-width: 85%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.4;
            animation: fadeIn 0.3s ease;
            word-wrap: break-word;
        }

        .message.ai {
            align-self: flex-start;
            background-color: #f1f5f9;
            color: #334155;
            border-bottom-left-radius: 2px;
            border: 1px solid #e2e8f0;
        }

        .message.user {
            align-self: flex-end;
            background-color: #2563eb;
            color: white;
            border-bottom-right-radius: 2px;
        }

        .chat-footer {
            padding: 15px;
            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid rgba(0,0,0,0.1);
            display: flex;
            gap: 10px;
            box-sizing: border-box;
            width: 100%;
        }
        .chat-footer input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            background: rgba(255,255,255,0.9);
            transition: border-color 0.2s;
        }
        .chat-footer input:focus {
            border-color: #2563eb;
        }
        .chat-footer button {
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
            flex-shrink: 0;
        }
        .chat-footer button:hover {
            background-color: #1e40af;
        }
        .chat-footer button svg {
            width: 18px;
            height: 18px;
            fill: white;
        }

        #logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        #logo-instansi {
            text-align: right;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            animation: fadeIn 1s ease-in-out;
        }

        #logo-instansi h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #3b82f6;
        }

        #logo-instansi p {
            margin: 2px 0 0 0;
            font-size: 14px;
            font-weight: 600;
            color: #cbd5e1;
        }

        #logo-separator {
            color: #64748b;
            font-size: 20px;
            font-weight: bold;
            font-family: sans-serif;
        }

        #unity-logo {
            position: relative !important;
            margin: 0 !important;
            transform: scale(0.7);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div id="chat-widget">
        <div class="chat-header">
            <span id="chat-title">Konsultasi AI</span>
            <button class="close-btn" onclick="TutupChat()">&#10005;</button>
        </div>
        
        <div class="chat-body" id="chat-body">
        </div>

        <div class="chat-footer">
            <input type="text" id="chat-input" placeholder="Ketik pesan..." onkeypress="HandleEnter(event)">
            <button onclick="KirimPesanUser()">
                <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            </button>
        </div>
    </div>

    <div id="unity-container" class="unity-desktop">
        <canvas id="unity-canvas" tabindex="-1"></canvas>
        <div id="unity-loading-bar">
            <div id="logo-container">
                <div id="logo-instansi">
                    <h1>VIRTUAL OFFICE</h1>
                    <p>KANREG VIII BKN</p>
                </div>
                <div id="logo-separator">X</div>
                <div id="unity-logo"></div>
            </div>
            <div id="unity-progress-bar-empty">
                <div id="unity-progress-bar-full"></div>
            </div>
        </div>
        <div id="unity-warning"> </div>
        <div id="unity-footer">
            <div id="unity-logo-title-footer"></div>
            <div id="unity-fullscreen-button"></div>
            <div id="unity-build-title">Pameran_Virtual_Production</div>
        </div>
    </div>

    <script>
        var canvas = document.querySelector("#unity-canvas");

        function unityShowBanner(msg, type) {
            var warningBanner = document.querySelector("#unity-warning");
            function updateBannerVisibility() {
                warningBanner.style.display = warningBanner.children.length ? 'block' : 'none';
            }
            var div = document.createElement('div');
            div.innerHTML = msg;
            warningBanner.appendChild(div);
            if (type == 'error') {
                div.style = 'background: red; padding: 10px;';
            } else {
                if (type == 'warning') div.style = 'background: yellow; padding: 10px;';
                setTimeout(function() {
                    warningBanner.removeChild(div);
                    updateBannerVisibility();
                }, 5000);
            }
            updateBannerVisibility();
        }

        var buildUrl = "{{ asset('Build') }}";
        var loaderUrl = buildUrl + "/VirtualOffice.loader.js";
        var config = {
            arguments: [],
            dataUrl: buildUrl + "/VirtualOffice.data",
            frameworkUrl: buildUrl + "/VirtualOffice.framework.js",
            codeUrl: buildUrl + "/VirtualOffice.wasm",
            streamingAssetsUrl: "StreamingAssets",
            companyName: "DefaultCompany",
            productName: "Pameran_Virtual_Production",
            productVersion: "0.1.0",
            showBanner: unityShowBanner,
        };

        if (/iPhone|iPad|iPod|Android/i.test(navigator.userAgent)) {
            var meta = document.createElement('meta');
            meta.name = 'viewport';
            meta.content = 'width=device-width, height=device-height, initial-scale=1.0, user-scalable=no, shrink-to-fit=yes';
            document.getElementsByTagName('head')[0].appendChild(meta);
            document.querySelector("#unity-container").className = "unity-mobile";
            canvas.className = "unity-mobile";
        } else {
            canvas.style.width = "100%";
            canvas.style.height = "100%";
        }

        document.querySelector("#unity-loading-bar").style.display = "block";
        window.myUnityInstance = null;

        var script = document.createElement("script");
        script.src = loaderUrl;
        script.onload = () => {
            createUnityInstance(canvas, config, (progress) => {
                document.querySelector("#unity-progress-bar-full").style.width = 100 * progress + "%";
            }).then((unityInstance) => {
                window.myUnityInstance = unityInstance;
                document.querySelector("#unity-loading-bar").style.display = "none";
                document.querySelector("#unity-fullscreen-button").onclick = () => {
                    unityInstance.SetFullscreen(1);
                };
            }).catch((message) => {
                alert(message);
            });
        };
        document.body.appendChild(script);
    </script>

    <script>
        const chatWidget = document.getElementById('chat-widget');
        const chatBody = document.getElementById('chat-body');
        const chatInput = document.getElementById('chat-input');
        const chatTitle = document.getElementById('chat-title');
        
        let aktifLoket = ""; 

        let memoriChat = {};

        function TutupChat() {
            chatWidget.style.display = 'none';
            
            if (window.myUnityInstance != null) {
                window.myUnityInstance.SendMessage('Player', 'LanjutJalan');
            }
            document.getElementById('unity-canvas').focus();
        }

        function TambahBalonChat(pesan, pengirim, simpanKeMemori = true) {
            if (simpanKeMemori && aktifLoket !== "") {
                memoriChat[aktifLoket].push({ pengirim: pengirim, teks: pesan });
            }

            const div = document.createElement('div');
            div.className = 'message ' + pengirim; 
            div.innerText = pesan;
            chatBody.appendChild(div);
            chatBody.scrollTop = chatBody.scrollHeight;

            return div; 
        }

        function HandleEnter(event) {
            if (event.key === 'Enter') {
                KirimPesanUser();
            }
        }

        function KirimPesanUser() {
            const pesan = chatInput.value.trim();
            if (pesan === '') return;

            TambahBalonChat(pesan, 'user', true);
            chatInput.value = ''; 

            const elemenKetik = TambahBalonChat('AI sedang mengetik...', 'ai', false);

            fetch('/api/vkepeg/klik-loket', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({ 
                    nama_loket: aktifLoket,
                    pesan: pesan 
                })
            })
            .then(response => response.json())
            .then(data => {
                elemenKetik.remove();
                TambahBalonChat("Pesan tercatat di sistem: " + pesan, 'ai', true);
                console.log("Respon dari Laravel:", data);
            })
            .catch(error => {
                elemenKetik.remove();
                TambahBalonChat("Maaf, terjadi kesalahan jaringan. Tidak dapat terhubung ke server.", 'ai', true);
                console.error("Error:", error);
            });
        }

        window.BukaFormKonsultasi = function(namaLoket) {
            chatWidget.style.display = 'flex';
            chatTitle.innerText = "Konsultasi - " + namaLoket.replace(/_/g, ' '); 
            aktifLoket = namaLoket;

            chatBody.innerHTML = '';

            if (!memoriChat[aktifLoket]) {
                memoriChat[aktifLoket] = [];
                TambahBalonChat("Anda telah terhubung dengan meja layanan " + namaLoket.replace(/_/g, ' ') + ". Ada yang bisa AI bantu terkait layanan ini?", 'ai', true);
            } else {
                memoriChat[aktifLoket].forEach(obrolan => {
                    TambahBalonChat(obrolan.teks, obrolan.pengirim, false); 
                });
            }
        };

        window.ProsesLogoutWeb = function() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin keluar dari V-Kepeg?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#3b82f6', 
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                } else {
                    if (window.myUnityInstance != null) {
                        window.myUnityInstance.SendMessage('Player', 'LanjutJalan');
                    }
                    document.getElementById('unity-canvas').focus();
                }
            });
        };

        window.TampilkanAlertArea = function(kodeArea) {
            let judul = "";
            let teks = "";

            if (kodeArea === "pintu_masuk") {
                judul = "Selamat Datang!";
                teks = "Anda telah memasuki area Kanreg VIII BKN.";
            } else if (kodeArea === "pintu_keluar") {
                judul = "Sampai Jumpa!";
                teks = "Anda akan meninggalkan area Kantor Kanreg VIII BKN, Apabila Ingin Logout Jalan Lurus Keluar Gerbang.";
            } else {
                judul = "Informasi";
                teks = "Anda memasuki area: " + kodeArea.replace(/_/g, ' ');
            }

            Swal.fire({
                title: judul,
                text: teks,
                icon: 'info',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Lanjutkan Perjalanan',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    if (window.myUnityInstance != null) {
                        window.myUnityInstance.SendMessage('Player', 'LanjutJalan');
                    }
                    document.getElementById('unity-canvas').focus();
                }
            });
        };
    </script>
</body>
</html>