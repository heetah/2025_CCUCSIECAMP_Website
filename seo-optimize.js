/**
 * SEO優化工具 - 用於改善網站在搜索引擎的表現
 * 2025 中正資工營 黑神話:悟Code
 */

// 延遲加載圖片
document.addEventListener("DOMContentLoaded", function() {
  const lazyImages = document.querySelectorAll("img.lazy");
  
  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver(function(entries, observer) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          const image = entry.target;
          image.src = image.dataset.src;
          if (image.dataset.srcset) {
            image.srcset = image.dataset.srcset;
          }
          image.classList.remove("lazy");
          imageObserver.unobserve(image);
        }
      });
    });

    lazyImages.forEach(function(image) {
      imageObserver.observe(image);
    });
  } else {
    // 備用方案：對不支援 IntersectionObserver 的瀏覽器
    let lazyLoadThrottleTimeout;
    
    function lazyLoad() {
      if (lazyLoadThrottleTimeout) {
        clearTimeout(lazyLoadThrottleTimeout);
      }

      lazyLoadThrottleTimeout = setTimeout(function() {
        const scrollTop = window.pageYOffset;
        lazyImages.forEach(function(img) {
          if (img.offsetTop < (window.innerHeight + scrollTop)) {
            img.src = img.dataset.src;
            if (img.dataset.srcset) {
              img.srcset = img.dataset.srcset;
            }
            img.classList.remove('lazy');
          }
        });
        if (lazyImages.length == 0) { 
          document.removeEventListener("scroll", lazyLoad);
          window.removeEventListener("resize", lazyLoad);
          window.removeEventListener("orientationChange", lazyLoad);
        }
      }, 20);
    }

    document.addEventListener("scroll", lazyLoad);
    window.addEventListener("resize", lazyLoad);
    window.addEventListener("orientationChange", lazyLoad);
  }
});

// 在頁面即將離開時預載下一頁
document.addEventListener("DOMContentLoaded", function() {
  const links = document.querySelectorAll('a');
  
  links.forEach(link => {
    if (link.hostname === window.location.hostname) {
      link.addEventListener('mouseover', function() {
        const href = link.getAttribute('href');
        if (href && !link.dataset.prefetched) {
          const prefetchLink = document.createElement('link');
          prefetchLink.rel = 'prefetch';
          prefetchLink.href = href;
          document.head.appendChild(prefetchLink);
          link.dataset.prefetched = true;
        }
      });
    }
  });
});

// 增加網站停留時間追蹤
document.addEventListener("DOMContentLoaded", function() {
  const startTime = new Date().getTime();
  
  window.addEventListener('beforeunload', function() {
    const endTime = new Date().getTime();
    const timeSpent = (endTime - startTime) / 1000;
    
    // 這裡可以整合 Google Analytics 或其他分析工具
    // 記錄用戶停留時間
    console.log(`用戶在頁面停留了 ${timeSpent} 秒`);
  });
});

// 添加結構化數據到各頁面
function addStructuredData(type, data) {
  const script = document.createElement('script');
  script.type = 'application/ld+json';
  script.text = JSON.stringify(data);
  document.head.appendChild(script);
}

// 改善頁面加載速度
window.addEventListener('load', function() {
  // 延遲加載非必要資源
  setTimeout(function() {
    const deferredScripts = document.querySelectorAll('script[defer-load]');
    deferredScripts.forEach(script => {
      const newScript = document.createElement('script');
      if (script.src) {
        newScript.src = script.src;
      } else {
        newScript.textContent = script.textContent;
      }
      document.body.appendChild(newScript);
      script.remove();
    });
  }, 2000);
}); 