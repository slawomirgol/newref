<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stwórz swój sklep</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="creation-page">
        <div class="creation-card">
            <h2>Stwórz swój sklep</h2>
            
            <form id="create-shop-form">
                <div class="form-group">
                    <label for="shop-name" class="form-label">Wpisz nazwę sklepu</label>
                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            id="shop-name" 
                            name="name" 
                            class="form-input" 
                            placeholder="np. Moja Kawiarnia"
                            required
                            autocomplete="off"
                        >
                        <div id="availability-indicator" class="availability-indicator"></div>
                    </div>
                </div>
                
                <button type="submit" id="submit-btn" class="btn btn-primary btn-lg" style="width: 100%;" disabled>
                    Stwórz sklep
                </button>
            </form>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
