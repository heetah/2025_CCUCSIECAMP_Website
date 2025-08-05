document.addEventListener('DOMContentLoaded', function() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const titlePNG = document.querySelector('.titlePNG');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    navbarCollapse.addEventListener('show.bs.collapse', function () {
        titlePNG.classList.add('hidden');
    });

    navbarCollapse.addEventListener('hide.bs.collapse', function () {
        titlePNG.classList.remove('hidden');
    });

    startTypingEffect();

    const images = [
        "imgs/pic1.JPG", 
        "imgs/pic2.JPG", 
        "imgs/pic3.JPG", 
        "imgs/pic4.JPG", 
        "imgs/pic5.JPG", 
        "imgs/pic6.JPG", 
        "imgs/pic7.JPG", 
        "imgs/pic8.JPG", 
        "imgs/pic9.JPG"
    ];
    
    const container = document.getElementById('image-container');
    if (container) {
        const imgElement = container.getElementsByTagName('img')[0];
        let index = 0;

        const preloadedImages = images.map(src => {
            const img = new Image();
            img.src = src;
            return img;
        });

        function updateImage() {
            imgElement.classList.remove('show');
            setTimeout(() => {
                imgElement.src = preloadedImages[index].src;
                imgElement.classList.add('show');
            }, 500);
        }

        const prevBtn = document.getElementById('prev');
        const nextBtn = document.getElementById('next');
        
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                index = (index - 1 + images.length) % images.length;
                updateImage();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                index = (index + 1) % images.length;
                updateImage();
            });
        }
    }

    // 新增課程內容動畫效果
    const courseItems = document.querySelectorAll('.course-item');
    courseItems.forEach((item, index) => {
        setTimeout(() => {
            item.classList.remove('hidden');
            item.classList.add('fade-in');
        }, index * 1000); // 每個項目延遲顯示
    });
});

function finishTypingEffect(element) {
    const fullText = element.textContent;
    
    element.textContent = fullText;

    element.classList.add('finished');

}

function startTypingEffect() {
    const typingElements = document.querySelectorAll('.text-typing');

    typingElements.forEach((element, index) => {
        setTimeout(() => {
            element.classList.add('visible');
            setTimeout(() => {
                finishTypingEffect(element);
            }, 3500);
        }, index * 1000);
    });
}