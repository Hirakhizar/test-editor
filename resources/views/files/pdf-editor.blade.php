<!DOCTYPE html>
<html>
<head>
  <title>PDF Editor</title>
  <meta charset="utf-8" />
  <script src="https://pdfjs.express/downloads/pdfjsexpress.js"></script>
  <style>
    #viewer { width: 100%; height: 100vh; }
  </style>
</head>
<body>
  <div id="viewer"></div>

  <script>
    WebViewer({
      path: 'https://pdfjs.express/lib',   // use CDN
      initialDoc: '/storage/{{ $file }}'   // PDF from storage
    }, document.getElementById('viewer')).then(instance => {
      const { docViewer, annotManager } = instance;
      console.log("PDF Editor Ready");
    });
  </script>
</body>
</html>
