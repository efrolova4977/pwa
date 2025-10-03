<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Grid with Player Counters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }
        .full-height {
            height: 100vh;
        }
        .player {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 18px;
            position: relative;
        }
        .counter-controls {
            display: flex;
            gap: 200px;
            margin-top: 10px;
            position: absolute;
            z-index: 1;
            flex-direction: column;

        }
        .score{
            font-size: 60px;
            line-height: 1.0;
            font-weight: bold;
            color: rgba(255, 255, 255, 0.62);
        }
        .counter-controls button {
            width: 60px;
            height: 60px;
            font-size: 25px;
            color: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0px 0px 5px #333533;
            line-height: 1;
            background:linear-gradient(180deg, rgba(241, 235, 235, 0.46), rgba(48, 44, 44, 0.22));
        }
        .menu {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 50%;             /* 50% от высоты */
            left: 50%;            /* 50% от ширины */
            transform: translate(-50%, -50%); /* смещаем обратно на половину */
            z-index: 1000;        /* поверх всего */
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #350202;
        }

    </style>
</head>
<body>

<script>
    const number_person = parseInt(localStorage.getItem('number_person')) || 6;

    // Парсим массив выбранных игроков из localStorage, если есть
    const selectedPers = JSON.parse(localStorage.getItem('selected_persons') || '[]');

    const defaultImages = [
        '/image/pers1.png',
        '/image/pers2.png',
        '/image/pers3.png',
        '/image/pers4.png',
        '/image/pers5.png',
        '/image/pers6.png',
    ];

    let startScore;
    if (localStorage.getItem('mode')==='standard'){
        startScore =20;
    }
    else{
        startScore =40;
    }

    function getRandomHexColor() {
        return '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
    }

    function renderGrid() {
        const oldContainer = document.querySelector('.container-fluid');
        if (oldContainer) oldContainer.remove();

        const container = document.createElement('div');
        container.classList.add('container-fluid', 'p-0');
        const menuDiv = document.createElement('div');
        menuDiv.classList.add('menu');

        let cols, rows;
        if (number_person === 1) { cols = 1; rows = 1; }
        else if (number_person === 2) { cols = 2; rows = 1; }
        else if (number_person === 4) { cols = 2; rows = 2; }
        else if (number_person === 6) { cols = 3; rows = 2; }
        else { cols = Math.ceil(Math.sqrt(number_person)); rows = Math.ceil(number_person / cols); }

        const rowHeight = 100 / rows;

        let personIndex = 0;
        for (let r = 0; r < rows; r++) {
            const rowDiv = document.createElement('div');
            rowDiv.classList.add('row', 'g-0');
            rowDiv.style.height = `${rowHeight}vh`;

            for (let c = 0; c < cols; c++) {
                if (personIndex >= number_person) break;

                const colDiv = document.createElement('div');
                const colSize = Math.floor(12 / cols);
                colDiv.classList.add(`col-${colSize}`, 'd-flex', 'justify-content-center', 'align-items-center');

                const playerDiv = document.createElement('div');
                playerDiv.classList.add('player');
                playerDiv.style.backgroundColor = getRandomHexColor();

                // Изображение игрока
                const img = document.createElement('img');
                img.src = selectedPers[personIndex]
                    ? '/image/' + selectedPers[personIndex] + '.png'  // если выбраны игроки
                    : defaultImages[personIndex] || '/image/default.png'; // иначе дефолт
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.borderRadius = '50%';
                img.style.objectFit = 'cover';
                img.style.marginBottom = '10px';
                playerDiv.append(img);

                // Счетчик
                const counter = document.createElement('div');
                counter.textContent = startScore;
                counter.classList.add('score');
                playerDiv.append(counter);

                // Кнопки +/-
                const controls = document.createElement('div');
                controls.classList.add('counter-controls');

                const minusBtn = document.createElement('button');
                minusBtn.textContent = '-';
                minusBtn.onclick = () => {
                    counter.textContent = Math.max(parseInt(counter.textContent) - 1);
                };

                const plusBtn = document.createElement('button');
                plusBtn.textContent = '+';
                plusBtn.onclick = () => {
                    counter.textContent = parseInt(counter.textContent) + 1;
                };

                controls.append(minusBtn, plusBtn);
                playerDiv.append(controls);

                colDiv.append(playerDiv);
                rowDiv.append(colDiv);
                personIndex++;
            }
            container.append(rowDiv);
        }

        container.append(menuDiv);
        document.body.append(container);
    }

    renderGrid();


    menuDiv.addEventListener('click', rotateMenu);
</script>

</body>
</html>
