
// 
function toastAlert (text="", className="bi bi-exclamation-triangle-fill fs-5", duration=3000, background="#6c757d") {
    Toastify({
        text: text,
        className: className,
        duration: duration,
        style: {
            background: background,
        }
    }).showToast();
}