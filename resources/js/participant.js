document.addEventListener("DOMContentLoaded", () => {

    // ===== SIDEBAR =====
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("mainContent");
    const texts = document.querySelectorAll(".menu-text");
    const toggleBtn = document.getElementById("toggleSidebar");

    if (toggleBtn) {
        toggleBtn.onclick = function () {
            if (sidebar.offsetWidth > 100) {
                sidebar.style.width = "80px";
                main.style.marginLeft = "80px";
                texts.forEach(el => { el.style.display = "none"; });
            } else {
                sidebar.style.width = "280px";
                main.style.marginLeft = "280px";
                texts.forEach(el => { el.style.display = "block"; });
            }
        }
    }

    // ===== MEMBER FIELDS =====
    const memberCountInput = document.getElementById('member_count');
    const memberFields = document.getElementById('member_fields');

    if (memberCountInput && memberFields) {
        function updateMemberFields(count) {
            memberFields.innerHTML = '';
            for (let i = 1; i <= count; i++) {
                memberFields.innerHTML += `
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-secondary">
                            Member ${i} ${i === 1 ? '(Team Leader)' : ''}
                        </label>
                        <input type="text" name="member_names[]"
                            placeholder="Full name"
                            class="px-4 py-3 bg-white border border-outline-variant rounded-lg text-body-md font-body-md transition-all">
                    </div>
                `;
            }
        }

        memberCountInput.addEventListener('input', () => {
            updateMemberFields(parseInt(memberCountInput.value) || 1);
        });

        updateMemberFields(parseInt(memberCountInput.value) || 1);
    }

    // ===== FOCUS CARD HIGHLIGHT =====
    document.querySelectorAll('input, select, textarea').forEach(el => {
        el.addEventListener('focus', () => {
            el.closest('.form-card')?.classList.add('shadow-lg', 'scale-[1.002]', 'border-primary');
        });
        el.addEventListener('blur', () => {
            el.closest('.form-card')?.classList.remove('shadow-lg', 'scale-[1.002]', 'border-primary');
        });
    });

    // ===== DROP ZONE UPLOAD =====
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-upload');
    const uploadLabel = document.getElementById('upload-label');

    if (dropZone) {
        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-primary', 'bg-primary/5');
        });

        ['dragleave', 'drop'].forEach(event => {
            dropZone.addEventListener(event, () => {
                dropZone.classList.remove('border-primary', 'bg-primary/5');
            });
        });

        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                uploadLabel.textContent = `File selected: ${this.files[0].name}`;
                uploadLabel.classList.add('text-primary');
            }
        });
    }

});