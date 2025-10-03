<body>
<div id="main_screen">
    <div id="main_screen_content">
        <div type="button" class="btn_start main_btn container d-flex mb-3">НАЧАТЬ</div>
        <div type="button" class="btn_rules main_btn container d-flex mb-3">ПРАВИЛА</div>
        <div type="button" class="btn_exit main_btn container d-flex ">ВЫЙТИ</div>
    </div>
</div>
<div id="fon">
</div>


<!--Модальные окна карточки-->
<div id="rules_screen">
    <div id="rules_screen_content">
        <div class="text_rules"></div>
        <img class="card_rules" src="image/rules.webp">
    </div>
    <div class="arrow_rules">
        <img class="arrow" src="image/arrow_right.png">
    </div>
</div>
</body>
</html>
<style>
    .rules_screen_content{
        position: relative;
        align-items: center;
        justify-content: center;
        display: flex;
    }
    .text_rules{
        font-size: 20px;
        color: black;
        position: absolute;
        top: 30%;
        left: 50%;
        transform: translate(-50%, -30%);
        text-align: center;
        z-index: 100000;

    }
    .arrow{
        position: absolute;
        z-index: 100;
        width: 150px;
        left: 300px;
        cursor: pointer;
    }
    .arrow_rules{
        position: relative;
        align-items: center;
        display: flex;
        justify-content: center;

    }
    .btn_rules {
        transition: transform 0.2s ease; /* плавный переход */
    }
    .btn_start {
        transition: transform 0.2s ease; /* плавный переход */
    }
    .btn_rules.btn_active{
        transform: scale(1.06);
    }
    .btn_start.btn_active{
        transform: scale(1.06);
    }
    #rules_screen{
        transition: transform 0.2s ease;
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    .card_rules{
        position: absolute;
        z-index: 100;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 35%;

    }
    #main_screen_content{
        position: absolute;
        top:40%;
    }
    #main_screen{
        background: url('/image/assets_task_01k60v016cf818y6f4wzfxk42n_1758817525_img_1.webp') no-repeat center center;
        background-size: cover;
        width: 100%;
        height: 100vh;
        align-items: center;
        justify-content: center;
        display: flex;
        position: relative;
    }
    #fon{
        background: url('/image/20250926_0002_Средневековый игровой фон_simple_compose_01k61awa5vekws5bw6h9c06bh5.png') no-repeat center center;
        background-size: cover;
        width: 100%;
        height: 100vh;
        align-items: center;
        justify-content: center;
        position: relative;
        display: none;
    }
    .main_btn{
        align-items:center;
        justify-content:center;
        font-family: "Apple Color Emoji";
        font-size: 30px;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.77);
        background-color:linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
        backdrop-filter: blur(15px);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        width: 350px;
        padding: 10px 40px;
        border-radius: 20px;
        transition: transform 0.7s ease;
    }
    .main_btn:hover{
        transform: scale(1.1);
    }

    @media(max-width:576px){
        #main_screen {
            background: url('image/main_screen.webp') no-repeat center center;
            height: 100vh;
        }
    }
    body{
        height: 100vh;
    }
    .arrow.pulse {
        animation: pulse 1s infinite alternate;
    }
    @keyframes pulse {
        from {
            transform: scale(1);
        }
        to {
            transform: scale(1.2);
        }
    }

</style>
<script>
    const main_screen = document.getElementById('main_screen');
    const fon = document.getElementById('fon');
    const rules = document.querySelector('.btn_rules');
    const rules_screen = document.getElementById('rules_screen');
    const arrow = document.querySelector('.arrow');
    rules.addEventListener('click', () => {
        rules.classList.add('btn_active');
        setTimeout(() => {
            rules_screen.style.display = 'flex';
            rules.classList.remove('btn_active');
            arrow.classList.add('pulse');
        },200)})
    rules_screen.addEventListener('click', function(e) {
        if (e.target === rules_screen) {
            rules_screen.style.display = 'none';
            arrow.classList.remove('pulse');
        }
    })

    const play = document.querySelector('.btn_start');
    play.addEventListener('click', () => {
        play.classList.add('btn_active');
        setTimeout(()=>{
            main_screen.style.display = 'none';
            window.location.href=('/site/menu');
            play.classList.remove('btn_active');
        },200)})

    const rulesText=['Первый текст', 'Второй текст', 'Третий текст']
    const textBlock=document.querySelector('.text_rules');

    let currentText = 0;
    function changeText(index){
        textBlock.textContent=rulesText[index];
    }
    changeText(currentText)
    arrow.addEventListener('click', () => {
        currentText = (currentText + 1) % rulesText.length;
        changeText(currentText)
    })

</script>