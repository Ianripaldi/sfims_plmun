
const uploadBtn = document.getElementById('uploadBtn');
const profilePicInput = document.getElementById('profilePic');
const profilePreview = document.getElementById('profilePreview');

uploadBtn.addEventListener('click', () => {
  profilePicInput.click();
});

profilePicInput.addEventListener('change', () => {
  const file = profilePicInput.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      profilePreview.src = e.target.result;
    };
    reader.readAsDataURL(file);
  }
});



if (uploadBtn && profilePic && profilePreview) {
  // Click button to trigger file input
  uploadBtn.addEventListener('click', function() {
    profilePic.click();
  });

  // Preview image when selected
  profilePic.addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
      // Validate file type
      const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
      if (!allowedTypes.includes(file.type)) {
        alert('❌ Please upload only JPG, PNG, GIF, or WEBP images!');
        profilePic.value = '';
        return;
      }
      
      // Validate file size (5MB max)
      const maxSize = 5 * 1024 * 1024; // 5MB
      if (file.size > maxSize) {
        alert('❌ Image too large! Maximum size is 5MB.');
        profilePic.value = '';
        return;
      }
      
      // Preview image
      const reader = new FileReader();
      reader.onload = function(e) {
        profilePreview.src = e.target.result;
        profilePreview.style.border = '3px solid #1c6928';
      }
      reader.readAsDataURL(file);
    }
  });
}


// Password Visibility Toggle
const passwordInput = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

togglePassword.addEventListener('click', () => {
  const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
  passwordInput.setAttribute('type', type);
  togglePassword.classList.toggle('fa-eye');
  togglePassword.classList.toggle('fa-eye-slash');
});

const departmentSelect = document.getElementById("department");
const programSelect = document.getElementById("program");
const majorSelect = document.getElementById("major");
const majorGroup = document.getElementById("major-group");


const universityData = {

  "CAS": {
    programs: {
      "Bachelor of Arts in Communication": [],
      "Bachelor of Science in Psychology": []
    }
  },

  "CBA": {
    programs: {
      "BS in Business Administration": [
        "Major in HRDM",
        "Major in Marketing Management",
        "Major in Operations Management"
      ]
    }
  },

  "COA": {
    programs: {
      "BS in Accountancy": [],
      "BS in Management Accounting": []
    }
  },

  "CCJ": {
    programs: {
      "BS in Criminology": [],
      "BS in Industrial Security Management": []
    }
  },

  "CITCS": {
    programs: {
      "BS in Computer Science": [],
      "BS in Information Technology": [],
      "Associate in Computer Technology": []
    }
  },

  "COM": {
    programs: {
      "Doctor of Medicine": []
    }
  },

  "CTE": {
    programs: {
      "Elementary Education": [
        "General Elementary Education"
      ],
      "Secondary Education": [
        "Major in Science",
        "Major in English",
        "Major in Social Science"
      ]
    }
  },

  "IPPG": {
    programs: {
      "Bachelor of Public Administration": [],
      "Bachelor of Arts in Political Science": []
    },

    "Institute of Social Work": {
      programs: {
        "Bachelor of Science in Social Work": []
      }
    },
  },



  "Earning Units": {
    programs: {
      "Professional Education (18 units for LET)": []
    }
  },

  "Non Academic Employee": {
    programs: {
      "Engineering": [],
      "Security Officer": [],
      "Maintenance": [],
      "Human Resource": [],
      "Registrar": [],
      "Others": [],
    }
  }
};

/* =========================
   POPULATE DEPARTMENTS
========================= */
for (const dept in universityData) {
  departmentSelect.innerHTML += `<option value="${dept}">${dept}</option>`;
}

/* =========================
   DEPARTMENT → PROGRAM
========================= */
departmentSelect.addEventListener("change", () => {
  programSelect.innerHTML = '<option value="">Select Program</option>';
  programSelect.disabled = true;

  majorSelect.innerHTML = '<option value="">Select Major</option>';
  majorGroup.style.display = "none";

  if (!departmentSelect.value) return;

  const programs = universityData[departmentSelect.value].programs;

  for (const prog in programs) {
    programSelect.innerHTML += `<option value="${prog}">${prog}</option>`;
  }

  programSelect.disabled = false;
});

/* =========================
   PROGRAM → MAJOR (CONDITIONAL)
========================= */
programSelect.addEventListener("change", () => {
  majorSelect.innerHTML = '<option value="">Select Major</option>';
  majorGroup.style.display = "none";

  if (!programSelect.value) return;

  const majors =
    universityData[departmentSelect.value].programs[programSelect.value];

  if (majors.length > 0) {
    majors.forEach(m => {
      majorSelect.innerHTML += `<option value="${m}">${m}</option>`;
    });
    majorGroup.style.display = "block";
  }
  else {
  majorGroup.style.display = "none"; // hide if none
}
});

