<div id ="personal_screen_content">
    <div id="personal_screen_content_inner" >
        <div class="container text-center">
            <h2 class="personal_text pb-3">Выберите персонажей</h2>
            <div class="check_personal row justify-content-center">
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers1.png">
                    </div>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers2.png">
                    </div>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers3.png">
                    </div>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers4.png">
                    </div>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers5.png">
                    </div>
                </div>
                <div class="col-6 col-md-4 mb-3">
                    <div class="pers_wrapper position-relative d-inline-block">
                        <img class="img-fluid pers" src="/image/pers6.png">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main_arrow right_arrow">
        <img class="arrow" src="/image/arrow_right.png">
    </div>
    <div class="main_arrow left_arrow">
        <a href="/site/menu"><img class="arrow" src="/image/arrow_right.png"></a>
    </div>
</div>
<style>
#personal_screen_content{
    background: url('/image/20250926_0021_Расширенное бежевое поле_remix_01k61by50mfn5vsjt2mrr3z6b9.png') no-repeat center center;
    background-size: cover;
    width: 100%;
    height: 100vh;
    justify-content: center;
    display: flex;
    position: relative;
}
.pers{
    width: 140px;
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.76);
    border-radius: 50%;
    transition: 0.3s;
}
.pers:hover{
    transform: scale(1.1);
}
.personal_point{
    position: absolute;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: rgba(39, 44, 42, 0.92);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    bottom: 5px;
    right: 5px;
    font-family: "Droid Serif";
    display: flex;
    justify-content: center; /* горизонтальное центрирование */
    align-items: center;     /* вертикальное центрирование */
    color: rgba(255, 255, 255, 0.28);
    font-size: 16px;
    font-weight: bold;

}
#personal_screen_content_inner{
    position: absolute;
    top: 110px;
}
.pers_wrapper{
    position: relative;
    display: inline-block;
}
.personal_point.count{
    content:" ";
    color:white;
}
.personal_text{
    text-transform: uppercase;
}
.main_arrow{
    position: absolute;
    top:50%;
    transform: translateY(-50%);
    width: 100px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}
.left_arrow {
    left: 100px;
}

.right_arrow {
    right: 120px;
    transition: transform 0.2s ease;
}
.right_arrow.pulse{
    animation: pulse 2s infinite; /*Бесконечно*/
}
@keyframes pulse {
    0%,100%{

    }
    50%{
        transform: scale(1.2);
    }
}

.arrow {
    width: 100px;
    height: auto;
    transition: transform 0.2s ease;
}
.left_arrow .arrow {
    transform: rotate(180deg);
}

.right_arrow .arrow {
    transform: rotate(0deg);
}


</style>
<script>
    const pers = document.querySelectorAll('.pers');
    const right = document.querySelector('.right_arrow');

    const maxSelected = parseInt(localStorage.getItem('number_person')) || 0;
    let selectedPers = JSON.parse(localStorage.getItem('selected_persons')) || [];

    // Присваиваем data-id, если нет
    pers.forEach((p, index) => {
        if (!p.dataset.id) {
            p.dataset.id = "pers" + (index+1);
        }
    });

    // Функция подсветки кнопки
    function checkAnimationBtn() {
        if (selectedPers.length === maxSelected) {
            right.classList.add('pulse');
        } else {
            right.classList.remove('pulse');
        }
    }

    // Восстановление выбора и цифр
    function restoreSelection() {
        selectedPers.forEach((id, index) => {
            const p = document.querySelector(`.pers[data-id="${id}"]`);
            if (!p) return; // на случай, если img нет на странице
            const wrapper = p.parentElement;
            if (!wrapper.querySelector('.personal_point')) {
                const point = document.createElement('div');
                point.classList.add('   personal_point');
                point.textContent = index + 1; // номер выбора
                wrapper.append(point);
            }
        });
        checkAnimationBtn();
    }

    // Клик по персонажуё//
    pers.forEach(p => {
        p.addEventListener('click', function() {
            const wrapper = p.parentElement;
            const existPoint = wrapper.querySelector('.personal_point');
            const id = p.dataset.id;

            if (existPoint) {
                existPoint.remove();
                selectedPers = selectedPers.filter(item => item !== id);

                // Пересчёт цифр
                selectedPers.forEach((persId, index) => {
                    const img = document.querySelector(`.pers[data-id="${persId}"]`);
                    const wrapper = img.parentElement;
                    const point = wrapper.querySelector('.personal_point');
                    if (point) point.textContent = index + 1;
                });
            } else {
                if (selectedPers.length < maxSelected) {
                    const point = document.createElement('div');
                    point.classList.add('personal_point');
                    point.textContent = selectedPers.length + 1;
                    wrapper.append(point);
                    selectedPers.push(id);
                } else {
                    alert("Вы можете выбрать только " + maxSelected + " персонажей!");
                }
            }

            localStorage.setItem('selected_persons', JSON.stringify(selectedPers));
            checkAnimationBtn();
        });
    });

    // Клик по стрелке вправо
    right.addEventListener('click', () => {
        if (selectedPers.length === maxSelected) {
            window.location.href = '/site/setting';
        } else {
            alert("Выберите всех персонажей!");
        }
    });

    // Восстанавливаем кружки и цифры после загрузки
    restoreSelection();

</script>
