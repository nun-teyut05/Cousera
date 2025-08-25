<style>
 #back-to-top {
    position: fixed;
    bottom: 20px;
    left: 20px;
    background: #007bff;
    color: #fff;
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s;
    z-index: 1000;
}

#back-to-top:hover {
    transform: scale(1.1);
}
</style>

 <button id="back-to-top" title="Về đầu trang">↑</button>
  <script>
          // Back to Top
    const backToTopBtn = document.getElementById('back-to-top');
    window.addEventListener('scroll', () => {
        backToTopBtn.style.display = window.scrollY > 300 ? 'block' : 'none';
    });
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    </script>