<div id="menu_screen_content">
    <div id="menu_screen_content_inner">
        <h2 class="setting_text pb-3">Настройки</h2>
        <h4 class="number_person">Количество участников</h4>
        <input type="number" class="input_person" min="1" max="6" onkeydown="return false;" onfocus="this.blur();">
        <h4 class="mode_text pt-3">Режим</h4>
        <div class="pb-5">
            <label class="radio-label pt-2">
                <input type="radio" name="browser" value="standard" id="standard">
                Standard
            </label>
            <label class="radio-label">
                <input type="radio" name="browser" value="commander" id="commander">
                Commander
            </label>
        </div>
        <div type="button" class="btn_next">Далее</div>
    </div>
    <div class="exit">
        <a href="/"><img src="/image/exit-no-bg-preview (carve.photos).png" alt="exit" class="door_exit"></a>
        <p class="exit_text">Выйти</p>
    </div>
</div>
<script>
    const inputPerson = document.querySelector('.input_person');
    const btnRadio = document.querySelectorAll('input[name="browser"]');
    const btnNext = document.querySelector('.btn_next');

    btnNext.addEventListener('click', function() {
        const number = inputPerson.value;
        const mode = document.querySelector('input[name="browser"]:checked').value;

        localStorage.setItem('number_person', number);
        localStorage.setItem('mode', mode);
        window.location.href = ('/site/personal');
    })
    window.addEventListener('DOMContentLoaded', function() {
        const savedNumber = localStorage.getItem('number_person');
        const savedMode = localStorage.getItem('mode');
        if (savedNumber) {
            inputPerson.value = savedNumber;
        }
        if (savedMode) {
            document.querySelector(`input[value="${savedMode}"]`).checked=true;
        }
    })
</script>
<style>
    .input_person{
        border-radius: 20px;
        padding:10px 20px;
        width: 100px;
        border: 2px solid #332701;
    }
    #menu_screen_content{
        background: url('/image/20250926_0021_Расширенное бежевое поле_remix_01k61by50mfn5vsjt2mrr3z6b9.png') no-repeat center center;
        background-size: cover;
        width: 100%;
        height: 100vh;
        align-items: center;
        justify-content: center;
        display: flex;
        position: relative;
    }
    #menu_screen_content_inner{
        text-align: center;
        position: absolute;
        top: 100px;
    }
    .setting_text{
        text-transform: uppercase;
        font-weight: bold;
    }
    .mode_text, .number_person, .radio-label{
        text-transform: uppercase;
    }
    .exit {
        position: absolute;
        top: 70px;
        left: 90px;
        display: flex;
        width: auto;
        flex-direction: column;
        align-items: center;
    }

    .door_exit {
        width: 80px;
        height: auto;
    }
    .exit_text {
        text-transform: uppercase;
        font-weight: bold;
    }

    .btn_next{
        background: url('/image/Снимок экрана 2025-09-26 в 02.20.13.png');
        color: rgba(255, 255, 255, 0.85);
        text-transform: uppercase;
        padding: 10px;
        border-radius: 10px;
        font-size: 20px;
    }
</style>