<script src="https://unpkg.com/html5-qrcode"></script>

<div id="reader" style="width:400px"></div>

<script>

function onScanSuccess(decodedText) {

window.location.href = "result.php?code="+decodedText

}

let scanner = new Html5QrcodeScanner("reader",{fps:10,qrbox:250})

scanner.render(onScanSuccess)

</script>