 <!-- Popup de Connexion -->
 <div id="popupOverlay"
     class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-75 d-flex justify-content-center align-items-center"
     style="z-index: 1050; backdrop-filter: blur(3px)">
     <div class="bg-white rounded p-4 shadow-lg" style="width: 95%; max-width: 500px; position: relative">
         <button onclick="closePopup()" class="btn-close position-absolute top-0 end-0 m-3"></button>

         <!-- Onglets -->
         <div class="d-flex border-bottom mb-4">
             <button id="loginTab" class="tab-btn active" onclick="switchTab('login')">
                 Connexion
             </button>
             <button id="signupTab" class="tab-btn" onclick="switchTab('signup')">
                 Inscription
             </button>
         </div>

         <!-- Formulaire Connexion -->
         <form id="loginForm">
             <h4 class="mb-3 text-center">Connexion</h4>
             @csrf
             <input type="email" id="login-email" name="email" class="form-control mb-3" placeholder="Adresse email" required />
             <input type="password" id="login-password" name="password" class="form-control mb-3" placeholder="Mot de passe" required />
             <button id="login-btn" class="btn btn-warning w-100 mb-2">
                 Continuer avec l'email</button>
         </form>
         <!-- Formulaire Inscription -->
         <form id="signupForm" class="d-none">
             <h4 class="mb-3 text-center">Inscription</h4>
             @csrf
             <input type="text" id="name" name="name" class="form-control mb-3" placeholder="Nom complet" required />
             <input type="email" id="email" name="email" class="form-control mb-3" placeholder="Adresse email" required />
             <input type="password" id="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required />
             <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer le mot de passe" required />
             <button id="register-btn" class="btn btn-success w-100 mb-2">Créer un compte</button>
         </form>

         <!-- Boutons alternatifs -->
         <button class="btn btn-light w-100 mb-2 d-flex align-items-center justify-content-center gap-2 border">
             <img src="https://img.icons8.com/color/16/google-logo.png" />
             Continuer avec Google
         </button>
         <button class="btn btn-light w-100 mb-3 d-flex align-items-center justify-content-center gap-2 border">
             <img src="https://img.icons8.com/ios-filled/16/mac-os.png" />
             Continuer avec Apple
         </button>
     </div>
 </div>
