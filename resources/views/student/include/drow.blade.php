
<!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- أيقونات Lucide -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- مكتبة Painterro -->
  <script src="https://unpkg.com/painterro/build/painterro.min.js"></script>

  <!-- أنماط شفافية لوحة الرسم -->
  <style>

    /* اجعل منطقة الرسم طبقة علوية تغطي الشاشة بخلفية شفافة */
    #paint {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: 10000;
      background: transparent !important;
       display: nonetd
    }

    /* أي عناصر داخل لوحة الرسم تكون شفافة */
    #paint * {
      background: transparent !important;
      box-shadow: none !important;
      background-image: none !important;
      border: none !important;
      outline: none !important;
    }

    /* عزل أنماط Painterro الافتراضية لتكون شفافة بالكامل */
    .ptro-window,
    .ptro-holder,
    .ptro-content,
    .ptro-top,
    .ptro-bottom,
    .ptro-canvas,
    .ptro-wrap {
      background-color: transparent !important;
    }

    /* ضمان شفافية عنصر الـ canvas نفسه داخل Painterro */
    .ptro-canvas canvas {
      background: transparent !important;
    }

    /* إخفاء واجهة Painterro الافتراضية التي قد تحتوي خلفيات */
    .ptro-top,
    .ptro-bottom,
    .ptro-toolbar {
      display: none !important;
    }

    /* إزالة أي حدود أو مؤثرات من حاويات Painterro */
    .ptro-window,
    .ptro-holder,
    .ptro-content,
    .ptro-wrap {
      border: none !important;
      box-shadow: none !important;
      backdrop-filter: none !important;
      filter: none !important;
    }

    /* شريط الأدوات ثابت وشفاف فوق المحتوى */
    .drawing-toolbar {
      position: fixed;
      top: 10px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10001;
      background: transparent !important;
    }

    /* عناصر شريط الأدوات بدون خلفيات وحدود */
    .drawing-toolbar input,
    .drawing-toolbar button,
    .drawing-toolbar label,
    .drawing-toolbar span {
      background: transparent !important;
      background-image: none !important;
      border: none !important;
      box-shadow: none !important;
      outline: none !important;
    }
  </style>


</head>

  <!-- شريط الأدوات -->
  <div class="drawing-toolbar flex items-center justify-center gap-4 mt-4 p-3 rounded-lg">
    <!-- زر الفرشاة -->
    <button id="brushBtn" class="tool-btn text-indigo-600 hover:text-white hover:bg-indigo-500 p-2 rounded-lg">
      <i data-lucide="brush"></i>
    </button>

    <!-- زر الممحاة -->
    <button id="eraserBtn" class="tool-btn text-gray-600 hover:text-white hover:bg-red-500 p-2 rounded-lg">
      <i data-lucide="eraser"></i>
    </button>

    <!-- اختيار اللون -->
    <label class="flex items-center gap-2">
      <i data-lucide="palette" class="text-purple-600"></i>
      <input type="color" id="colorPicker" value="#000000" class="cursor-pointer">
    </label>

    <!-- حجم الفرشاة -->
    <div class="flex items-center gap-2">
      <i data-lucide="circle-dot" class="text-blue-500"></i>
      <input type="range" id="brushSize" min="1" max="50" value="5" class="w-32 accent-indigo-600">
      <span id="sizeValue" class="text-sm text-gray-700">5px</span>
    </div>

    <!-- زر الحفظ -->
    <button id="saveBtn" class="tool-btn text-green-600 hover:text-white hover:bg-green-500 p-2 rounded-lg">
      <i data-lucide="save"></i>
    </button>

    <!-- زر مسح الكل -->
    <button id="clearBtn" class="tool-btn text-gray-600 hover:text-white hover:bg-gray-500 p-2 rounded-lg">
      <i data-lucide="trash-2"></i>
    </button>
  </div>

  <!-- منطقة الرسم -->
  <div id="paint"></div>

  <script>
    lucide.createIcons();

    // تهيئة لوحة الرسم
    const app = Painterro({
      id: 'paint',
      defaultTool: 'brush',
      saveHandler: function (image, done) {
        const link = document.createElement('a');
        link.download = 'my-drawing.png';
        link.href = image.asDataURL();
        link.click();
        done(true);
      }
    }).show();

    // عناصر التحكم
    const brushBtn = document.getElementById('brushBtn');
    const eraserBtn = document.getElementById('eraserBtn');
    const saveBtn = document.getElementById('saveBtn');
    const clearBtn = document.getElementById('clearBtn');
    const colorPicker = document.getElementById('colorPicker');
    const brushSize = document.getElementById('brushSize');
    const sizeValue = document.getElementById('sizeValue');

    // وظائف الأدوات
    brushBtn.addEventListener('click', () => app.setTool('brush'));
    eraserBtn.addEventListener('click', () => app.setTool('eraser'));
    colorPicker.addEventListener('input', e => app.setColor(e.target.value));
    brushSize.addEventListener('input', e => {
      const size = parseInt(e.target.value);
      sizeValue.textContent = size + 'px';
      app.setBrushSize(size);
    });
    saveBtn.addEventListener('click', () => app.save());
    clearBtn.addEventListener('click', () => app.clear());
  </script>

