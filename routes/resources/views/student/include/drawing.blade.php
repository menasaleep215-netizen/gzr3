<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>أداة الرسم - لوحة كاملة الشاشة مع شفافية</title>
  <style>
    * {
      box-sizing: border-box;
    }
    
    body { 
      margin: 0; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #e3f2fd, #f9fbe7); 
      overflow: auto;
      height: 100vh;
      padding: 20px;
    }
    
    #toolbar {
      position: fixed; 
      top: 10px; 
      left: 50%; 
      transform: translateX(-50%);
      display: flex; 
      flex-wrap: wrap; 
      gap: 10px; 
      justify-content: center;
      align-items: center;
      background: rgba(255, 255, 255, 0.95); 
      padding: 12px; 
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15); 
      z-index: 10000;
      max-width: 95vw;
      backdrop-filter: blur(5px);
    }
    
    button, select, input[type="color"], input[type="range"] {
      padding: 8px 12px; 
      border-radius: 8px; 
      border: 1px solid #ddd;
      background: white; 
      cursor: pointer; 
      transition: all 0.2s;
      font-family: inherit;
      font-size: 14px;
    }
    
    button:hover, select:hover, input:hover { 
      background: #f5f5f5; 
      transform: translateY(-2px);
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    button:active {
      transform: translateY(0);
    }
    
    #canvas {
      position: fixed; 
      top: 0; 
      left: 0; 
      width: 100vw; 
      height: 100vh;
      border: none; 
      touch-action: none;
      display: none;
      z-index: 9999;
      cursor: crosshair;
    }
    #closeCanvasGlobal {
      position: fixed;
      top: 8px;
      right: 8px;
      z-index: 10002;
      background: rgba(255,255,255,0.95);
      border: 1px solid #ddd;
      border-radius: 999px;
      padding: 6px 10px;
      line-height: 1;
      display: none;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
  
    #canvas.active {
      pointer-events: auto;
    }
    
    #opacityControl { 
      width: 120px; 
    }
    
    #sizeValue {
      display: inline-block;
      min-width: 30px;
      text-align: center;
      font-weight: bold;
    }
    
    .tool-group {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(240, 240, 240, 0.7);
      padding: 5px 10px;
      border-radius: 8px;
    }
    
    label {
      font-size: 14px;
      color: #555;
      white-space: nowrap;
    }
    
    /* محتوى الصفحة */
    .page-content {
      max-width: 1200px;
      margin: 80px auto 40px;
      padding: 20px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .content-section {
      margin-bottom: 40px;
      padding: 20px;
      border-bottom: 1px solid #eee;
    }
    
    .content-section h2 {
      color: #2c3e50;
      margin-bottom: 15px;
    }
    
    .content-section p {
      line-height: 1.6;
      color: #555;
      margin-bottom: 15px;
    }
    
    .image-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    
    .image-gallery img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    /* تحسينات للهواتف */
    @media (max-width: 768px) {
      #toolbar {
        top: 5px;
        padding: 10px;
        gap: 8px;
      }
      
      button, select, input[type="color"], input[type="range"] {
        padding: 6px 8px;
        font-size: 13px;
      }
      
      #opacityControl {
        width: 100px;
      }
      
      .tool-group {
        padding: 4px 8px;
      }
      
      .page-content {
        margin-top: 120px;
        padding: 15px;
      }
    }
    
    @media (max-width: 480px) {
      #toolbar {
        flex-direction: column;
        align-items: stretch;
        width: 90%;
      }
      
      .tool-group {
        justify-content: space-between;
      }
    }
    
    .hidden {
      display: none !important;
    }
  </style>
</head>
<body>
  <button id="closeCanvasGlobal" title="إغلاق اللوحة">✖️</button>
  
  <div id="toolbar">
    
    <div class="tool-group">
      <label for="tool">الأداة:</label>
      <select id="tool">
        <option value="brush">فرشاة</option>
        <option value="line">خط</option>
        <option value="rect">مستطيل</option>
        <option value="circle">دائرة</option>
        <option value="triangle">مثلث</option>
        <option value="ellipse">شكل بيضاوي</option>
        <option value="axis">نظام محاور</option>
        <option value="square">مربع</option>
        <!-- <option value="parabola">قطع مكافئ</option> -->
        <option value="polygon">مضلع</option>
        <!-- <option value="sin">دالة جيب</option>
        <option value="tan">دالة ظل</option>
        <option value="cos">دالة جيب تمام</option> -->
      </select>
    </div>
    
    <div class="tool-group">
      <input type="color" id="color" value="#000000" title="لون الرسم">
      <input type="range" id="size" min="1" max="50" value="5" title="حجم الفرشاة">
      <span id="sizeValue">5</span>
    </div>
    
    <div class="tool-group">
      <label for="opacityControl">شفافية:</label>
      <input type="range" id="opacityControl" min="0" max="1" step="0.01" value="0.8" title="شفافية اللوحة">
      <span id="opacityValue">0.8</span>
    </div>
    
    <button id="undo">↩️ تراجع</button>
    <button id="clear">🧹 مسح الكل</button>
    <button id="saveFullPage">💾 حفظ الصفحة كاملة</button>
  </div>



  <canvas id="canvas"></canvas>

  <script>
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const toolSelect = document.getElementById('tool');
    const colorPicker = document.getElementById('color');
    const sizePicker = document.getElementById('size');
    const sizeValue = document.getElementById('sizeValue');
    const clearBtn = document.getElementById('clear');
    const undoBtn = document.getElementById('undo');
    const saveFullPageBtn = document.getElementById('saveFullPage');
    const opacityControl = document.getElementById('opacityControl');
    const opacityValue = document.getElementById('opacityValue');
    const toolbar = document.getElementById('toolbar');
    const closeGlobalBtn = document.getElementById('closeCanvasGlobal');

    function updateCloseVisible(){
      const visible = getComputedStyle(canvas).display !== 'none' || getComputedStyle(toolbar).display !== 'none';
      closeGlobalBtn.style.display = visible ? 'inline-block' : 'none';
    }

    const observerCanvas = new MutationObserver(updateCloseVisible);
    observerCanvas.observe(canvas, { attributes: true, attributeFilter: ['style','class'] });
    const observerToolbar = new MutationObserver(updateCloseVisible);
    observerToolbar.observe(toolbar, { attributes: true, attributeFilter: ['style','class'] });
    updateCloseVisible();

    closeGlobalBtn.addEventListener('click', function(){
      toolbar.style.display = 'none';
      canvas.style.display = 'none';
      canvas.classList.remove('active');
      updateCloseVisible();
      const quizToggle = document.getElementById('toggleDrawingBtn');
      if (quizToggle) { quizToggle.textContent = 'إظهار اللوحة'; }
    });

    // تهيئة المتغيرات
    let drawing = false;
    let startX, startY;
    let savedImageData = null;
    let history = [];
    
    // إنشاء طبقة خلفية مستقلة للشفافية
    const bgCanvas = document.createElement('canvas');
    const bgCtx = bgCanvas.getContext('2d');

    // إنشاء طبقة للرسومات فقط (بدون خلفية)
    const contentCanvas = document.createElement('canvas');
    const contentCtx = contentCanvas.getContext('2d');

    // تهيئة حجم الكانفاس
    function resizeCanvas() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      bgCanvas.width = canvas.width;
      bgCanvas.height = canvas.height;
      contentCanvas.width = canvas.width;
      contentCanvas.height = canvas.height;
      
      updateBackground();
      
      // إعادة رسم المحتوى الحالي بعد تغيير الحجم
      if (history.length > 0) {
        contentCtx.putImageData(history[history.length - 1], 0, 0);
        redraw();
      }
    }
    
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function updateBackground(){
      // تحديث الخلفية الشفافة
      bgCtx.clearRect(0, 0, bgCanvas.width, bgCanvas.height);
      bgCtx.fillStyle = `rgba(255, 255, 255, ${opacityControl.value})`;
      bgCtx.fillRect(0, 0, bgCanvas.width, bgCanvas.height);
      
      // تحديث قيمة الشفافية المعروضة
      opacityValue.textContent = opacityControl.value;
      
      // إعادة رسم المحتوى مع الخلفية الجديدة
      redraw();
    }

    opacityControl.addEventListener('input', updateBackground);
    
    // تحديث عرض حجم الفرشاة
    sizePicker.addEventListener('input', () => {
      sizeValue.textContent = sizePicker.value;
    });

    function saveState(){ 
      // حفظ الحالة الحالية في التاريخ
      history.push(contentCtx.getImageData(0, 0, contentCanvas.width, contentCanvas.height)); 
      
      // تحديد الحد الأقصى لعدد الحالات المحفوظة
      const maxHistoryStates = 20;
      if(history.length > maxHistoryStates) {
        history.shift(); // إزالة أقدم حالة إذا تجاوزنا الحد
      }
    }
    
    function undo(){ 
      if(history.length > 1) {
        // إزالة الحالة الحالية
        history.pop();
        
        // استعادة الحالة السابقة
        const previousState = history[history.length - 1];
        contentCtx.putImageData(previousState, 0, 0);
        redraw();
      } else if (history.length === 1) {
        // إذا كانت هناك حالة واحدة فقط، امسح كل شيء
        contentCtx.clearRect(0, 0, contentCanvas.width, contentCanvas.height);
        history = [];
        redraw();
      }
    }

    function startDraw(x, y){ 
      drawing = true; 
      startX = x; 
      startY = y; 
      
      // حفظ الحالة الحالية قبل البدء بالرسم
      savedImageData = contentCtx.getImageData(0, 0, contentCanvas.width, contentCanvas.height); 
      
      if(toolSelect.value === 'brush') {
        contentCtx.beginPath(); 
        contentCtx.moveTo(x, y); 
      }
    }

    function draw(x, y){
      if(!drawing) return;
      
      // استعادة الحالة السابقة
      contentCtx.putImageData(savedImageData, 0, 0);
      
      // إعدادات الرسم
      contentCtx.strokeStyle = colorPicker.value;
      contentCtx.fillStyle = colorPicker.value;
      contentCtx.lineWidth = parseInt(sizePicker.value);
      contentCtx.lineCap = 'round';
      contentCtx.lineJoin = 'round';
      
      const tool = toolSelect.value;
      
      switch(tool){
        case 'brush': 
          contentCtx.lineTo(x, y); 
          contentCtx.stroke(); 
          break;
          
        case 'line': 
          contentCtx.beginPath(); 
          contentCtx.moveTo(startX, startY); 
          contentCtx.lineTo(x, y); 
          contentCtx.stroke(); 
          break;
          
        case 'rect': 
          contentCtx.beginPath();
          const width = x - startX;
          const height = y - startY;
          contentCtx.rect(startX, startY, width, height);
          contentCtx.stroke();
          break;
          
        case 'circle': 
          const radius = Math.sqrt(Math.pow(x - startX, 2) + Math.pow(y - startY, 2));
          contentCtx.beginPath(); 
          contentCtx.arc(startX, startY, radius, 0, Math.PI * 2); 
          contentCtx.stroke(); 
          break;
          
        case 'square': 
          const side = Math.max(Math.abs(x - startX), Math.abs(y - startY));
          const dirX = x > startX ? 1 : -1;
          const dirY = y > startY ? 1 : -1;
          contentCtx.beginPath();
          contentCtx.rect(startX, startY, side * dirX, side * dirY);
          contentCtx.stroke();
          break;
          
        case 'triangle': 
          contentCtx.beginPath(); 
          contentCtx.moveTo(startX, startY); 
          contentCtx.lineTo(x, y); 
          contentCtx.lineTo(startX * 2 - x, y); 
          contentCtx.closePath(); 
          contentCtx.stroke(); 
          break;
          
        case 'ellipse': 
          const radiusX = Math.abs(x - startX);
          const radiusY = Math.abs(y - startY);
          contentCtx.beginPath(); 
          contentCtx.ellipse(startX, startY, radiusX, radiusY, 0, 0, Math.PI * 2); 
          contentCtx.stroke(); 
          break;
          
        case 'axis': 
          drawAxis(); 
          break;
          
        case 'parabola': 
          drawParabola(startX, startY); 
          break;
          
        case 'polygon': 
          drawPolygon(startX, startY, x, y, 6); 
          break;
          
        case 'sin': 
          drawTrig('sin', startX, startY); 
          break;
          
        case 'cos': 
          drawTrig('cos', startX, startY); 
          break;
          
        case 'tan': 
          drawTrig('tan', startX, startY); 
          break;
      }
      
      // إعادة رسم المحتوى على الكانفاس الرئيسي
      redraw();
    }

    function endDraw(){ 
      if(drawing) {
        drawing = false; 
        saveState(); 
      }
    }
    
    // إصلاح مشكلة الإحداثيات
    function getCoords(e){ 
      const rect = canvas.getBoundingClientRect(); 
      const scaleX = canvas.width / rect.width;
      const scaleY = canvas.height / rect.height;
      
      if(e.touches){
        const t = e.touches[0]; 
        return {
          x: (t.clientX - rect.left) * scaleX, 
          y: (t.clientY - rect.top) * scaleY
        };
      } 
      return {
        x: (e.clientX - rect.left) * scaleX, 
        y: (e.clientY - rect.top) * scaleY
      }; 
    }

    // إضافة مستمعي الأحداث
    canvas.addEventListener('mousedown', e => {
      startDraw(getCoords(e).x, getCoords(e).y);
    });
    
    canvas.addEventListener('mousemove', e => {
      draw(getCoords(e).x, getCoords(e).y);
    });
    
    canvas.addEventListener('mouseup', endDraw);
    canvas.addEventListener('mouseout', endDraw);
    
    canvas.addEventListener('touchstart', e => {
      startDraw(getCoords(e).x, getCoords(e).y); 
      e.preventDefault();
    }, {passive: false});
    
    canvas.addEventListener('touchmove', e => {
      draw(getCoords(e).x, getCoords(e).y); 
      e.preventDefault();
    }, {passive: false});
    
    canvas.addEventListener('touchend', endDraw);

    // أحداث الأزرار
    undoBtn.addEventListener('click', undo);
    
    clearBtn.addEventListener('click', () => { 
      contentCtx.clearRect(0, 0, contentCanvas.width, contentCanvas.height); 
      history = [];
      redraw(); 
    });
    
    // حفظ الصفحة كاملة مع المحتوى والرسومات
    saveFullPageBtn.addEventListener('click', async () => { 
      const toolbar = document.getElementById('toolbar');
      // إخفاء شريط الأدوات قبل التقاط الصورة
      toolbar.style.display = 'none';
      
      // استخدام html2canvas لالتقاط الصفحة كاملة
      try {
        // تحميل مكتبة html2canvas ديناميكياً
        if (typeof html2canvas === 'undefined') {
          const script = document.createElement('script');
          script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
          document.head.appendChild(script);
          
          // الانتظار حتى يتم تحميل المكتبة
          await new Promise(resolve => {
            script.onload = resolve;
          });
        }
        
        // إعطاء وقت للمتصفح لإخفاء العناصر قبل التقاط الصورة
        await new Promise(resolve => setTimeout(resolve, 100));
        
        // التقاط الصفحة كاملة بدون شريط الأدوات
        const pageCanvas = await html2canvas(document.body, {
          useCORS: true,
          allowTaint: true,
          scale: 1,
          scrollX: 0,
          scrollY: -window.scrollY,
          width: document.documentElement.scrollWidth,
          height: document.documentElement.scrollHeight,
          ignoreElements: (element) => {
            // تجاهل شريط الأدوات في الصورة
            return element.id === 'toolbar';
          }
        });
        
        // إنشاء كانفاس نهائي يجمع بين الصفحة والرسومات
        const finalCanvas = document.createElement('canvas');
        finalCanvas.width = pageCanvas.width;
        finalCanvas.height = pageCanvas.height;
        const finalCtx = finalCanvas.getContext('2d');
        
        // رسم الصفحة أولاً
        finalCtx.drawImage(pageCanvas, 0, 0);
        
        // ثم رسم الرسومات فوق الصفحة
        finalCtx.drawImage(canvas, 0, 0);
        
        // تحويل إلى صورة وحفظ
        finalCanvas.toBlob(blob => { 
          const link = document.createElement('a'); 
          link.href = URL.createObjectURL(blob); 
          link.download = 'الصفحة_كاملة_مع_الرسومات.png'; 
          link.click(); 
          URL.revokeObjectURL(link.href);
          
          // إعادة إظهار شريط الأدوات
          toolbar.style.display = 'flex';
        });
        
      } catch (error) {
        console.error('Error capturing page:', error);
        alert('حدث خطأ أثناء حفظ الصفحة. يرجى المحاولة مرة أخرى.');
        
        // في حالة الخطأ، إعادة إظهار شريط الأدوات
        toolbar.style.display = 'flex';
      }
    });


    function redraw(){ 
      // مسح الكانفاس الرئيسي
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      
      // رسم الخلفية الشفافة أولاً
      ctx.drawImage(bgCanvas, 0, 0);
      
      // ثم رسم المحتوى فوق الخلفية
      ctx.drawImage(contentCanvas, 0, 0);
    }

    // دوال الرسم الخاصة
    function drawAxis(){ 
      const midX = contentCanvas.width / 2;
      const midY = contentCanvas.height / 2;
      
      contentCtx.save();
      contentCtx.strokeStyle = '#888';
      contentCtx.lineWidth = 1;
      contentCtx.setLineDash([5, 5]);
      
      contentCtx.beginPath(); 
      // المحور الأفقي
      contentCtx.moveTo(0, midY); 
      contentCtx.lineTo(contentCanvas.width, midY); 
      // المحور الرأسي
      contentCtx.moveTo(midX, 0); 
      contentCtx.lineTo(midX, contentCanvas.height); 
      contentCtx.stroke();
      
      contentCtx.restore();
    }
    
    function drawPolygon(x1, y1, x2, y2, sides){ 
      const radius = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2));
      contentCtx.beginPath(); 
      for(let i = 0; i < sides; i++){ 
        const angle = (i * 2 * Math.PI) / sides; 
        const px = x1 + radius * Math.cos(angle); 
        const py = y1 + radius * Math.sin(angle); 
        if(i === 0) {
          contentCtx.moveTo(px, py);
        } else {
          contentCtx.lineTo(px, py);
        }
      } 
      contentCtx.closePath(); 
      contentCtx.stroke();
    }
    
    function drawParabola(x1, y1){ 
      contentCtx.beginPath(); 
      for(let x = -200; x <= 200; x += 5){ 
        const y = 0.01 * x * x;
        const px = x1 + x;
        const py = y1 + y;
        
        if(x === -200) {
          contentCtx.moveTo(px, py);
        } else {
          contentCtx.lineTo(px, py);
        }
      } 
      contentCtx.stroke();
    }
    
    function drawTrig(type, offsetX, offsetY){ 
      const amplitude = 50; // سعة الموجة
      const frequency = 0.05; // تردد الموجة
      
      contentCtx.beginPath(); 
      for(let x = 0; x <= contentCanvas.width; x += 5){ 
        let y;
        const adjustedX = (x - offsetX) * frequency;
        
        switch(type){ 
          case 'sin':
            y = Math.sin(adjustedX) * amplitude; 
            break; 
          case 'cos':
            y = Math.cos(adjustedX) * amplitude; 
            break; 
          case 'tan':
            // نحد من قيمة الظل لتجنب القيم الكبيرة جدًا
            y = Math.tan(adjustedX) * 10; 
            if (Math.abs(y) > 200) y = 200 * Math.sign(y);
            break;
        } 
        
        if(x === 0) {
          contentCtx.moveTo(x, offsetY + y);
        } else {
          contentCtx.lineTo(x, offsetY + y);
        }
      } 
      contentCtx.stroke();
    }
    
    // تهيئة الخلفية عند البدء
    updateBackground();
    
    // حفظ الحالة الأولية
    saveState();
  </script>
</body>
</html>