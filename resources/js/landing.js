import * as THREE from 'three';

const canvas = document.getElementById('air-canvas');
if (canvas) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(55, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 28;

    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);

    const geometry = new THREE.BufferGeometry();
    const points = new Float32Array(800 * 3);
    for (let i = 0; i < points.length; i++) points[i] = (Math.random() - 0.5) * 60;
    geometry.setAttribute('position', new THREE.BufferAttribute(points, 3));

    const material = new THREE.PointsMaterial({ color: '#5eead4', size: 0.18, transparent: true, opacity: 0.85 });
    const cloud = new THREE.Points(geometry, material);
    scene.add(cloud);

    const animate = () => {
        cloud.rotation.y += 0.0009;
        cloud.rotation.x += 0.0005;
        renderer.render(scene, camera);
        requestAnimationFrame(animate);
    };
    animate();

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
}

document.querySelectorAll('.animate-on-scroll').forEach((el) => {
    const observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                el.classList.add('show');
                observer.unobserve(el);
            }
        },
        { threshold: 0.08, rootMargin: '0px 0px -6% 0px' }
    );
    observer.observe(el);
});
