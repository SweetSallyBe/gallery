export function slider() {
    let sliderContainer = document.getElementById('sliderContainer');
    let slider = document.getElementById('slider');
    if (typeof (sliderContainer) == 'undefined' || sliderContainer == null) {
        return;
    }
    let cards = slider.getElementsByTagName('li');
    let elementsToShow = 3;

    let buttonPrev = document.getElementById('buttonPrev');
    let buttonNext = document.getElementById('buttonNext');

    let sliderContainerWidth = sliderContainer.clientWidth;

    let cardWith = sliderContainerWidth / elementsToShow;

    slider.style.width = cards.length * cardWith + 'px';
    slider.style.marginLeft = 0;

    for (let index = 0; index < cards.length; index++) {
        const element = cards[index];
        element.style.width = cardWith + 'px';
    }

    document.getElementById('buttonPrev').addEventListener("click", sliderPrev);
    document.getElementById('buttonNext').addEventListener("click", sliderNext);

    function sliderPrev() {
        //slice om 'px' weg te filteren
        let currentLeftPos = parseInt(slider.style.marginLeft.slice(0, -2));
        let currentLeftPosAbs = Math.abs(currentLeftPos);
        let sliderWidth = cardWith * (cards.length - elementsToShow);

        if ((currentLeftPosAbs + cardWith) < sliderWidth) {
            let newPos = currentLeftPos - cardWith;
            slider.style.marginLeft = (newPos) + 'px';
        }
    }

    function sliderNext() {
        let currentLeftPos = parseInt(slider.style.marginLeft.slice(0, -2));
        let currentLeftPosAbs = Math.abs(currentLeftPos);
        if (currentLeftPosAbs > 0) {
            let newPos = currentLeftPos + cardWith;
            if (currentLeftPos > 0) {
                newPos = 0;
            }
            slider.style.marginLeft = (newPos) + 'px';
        }
    }
}
