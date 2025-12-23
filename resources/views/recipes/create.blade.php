@extends('layouts.app')

@section('title', 'Добавить новый рецепт - Вкусная книга')

@section('content')
<div class="create-recipe-page">
    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-content">
            <h1><i class="fas fa-plus-circle"></i> Создать новый рецепт</h1>
            <p>Поделитесь своим кулинарным шедевром с сообществом любителей готовить</p>
        </div>
        <div class="header-illustration">
            <i class="fas fa-cheese"></i>
            <i class="fas fa-carrot"></i>
            <i class="fas fa-utensil-spoon"></i>
        </div>
    </div>

    <!-- Прогресс бар -->
    <div class="progress-bar">
        <div class="progress-step active">
            <span class="step-number">1</span>
            <span class="step-label">Основная информация</span>
        </div>
        <div class="progress-step">
            <span class="step-number">2</span>
            <span class="step-label">Ингредиенты</span>
        </div>
        <div class="progress-step">
            <span class="step-number">3</span>
            <span class="step-label">Приготовление</span>
        </div>
        <div class="progress-step">
            <span class="step-number">4</span>
            <span class="step-label">Завершение</span>
        </div>
    </div>

    <!-- Форма -->
    <div class="recipe-form-container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Успешно!</strong>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Ошибка!</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('recipes.store') }}" enctype="multipart/form-data" id="recipeForm">
            @csrf

            <!-- Шаг 1: Основная информация -->
            <div class="form-step active" id="step1">
                <div class="step-header">
                    <h2><i class="fas fa-info-circle"></i> Основная информация</h2>
                    <p>Расскажите о вашем рецепте</p>
                </div>

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Название рецепта *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control"
                               value="{{ old('title') }}"
                               placeholder="Придумайте интересное название"
                               required>
                        <div class="form-hint">Например: "Сырники с малиновым соусом"</div>
                    </div>

                    <div class="form-group full-width">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i> Описание рецепта *
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-control"
                                  rows="4"
                                  placeholder="Опишите ваш рецепт, его особенности, историю происхождения..."
                                  required>{{ old('description') }}</textarea>
                        <div class="form-hint">Расскажите, почему этот рецепт особенный</div>
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-tag"></i> Категория *
                        </label>
                        <div class="select-wrapper">
                            <select id="category_id" name="category_id" class="form-control" required>
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                                            data-color="{{ $category->color }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="difficulty" class="form-label">
                            <i class="fas fa-signal"></i> Сложность *
                        </label>
                        <div class="difficulty-buttons">
                            <label class="difficulty-option">
                                <input type="radio" name="difficulty" value="easy" 
                                       {{ old('difficulty') == 'easy' ? 'checked' : '' }} required>
                                <div class="difficulty-card">
                                    <div class="difficulty-icon easy">
                                        <i class="fas fa-smile"></i>
                                    </div>
                                    <span class="difficulty-label">Легко</span>
                                    <span class="difficulty-desc">Для начинающих</span>
                                </div>
                            </label>
                            
                            <label class="difficulty-option">
                                <input type="radio" name="difficulty" value="medium"
                                       {{ old('difficulty') == 'medium' ? 'checked' : '' }}>
                                <div class="difficulty-card">
                                    <div class="difficulty-icon medium">
                                        <i class="fas fa-meh"></i>
                                    </div>
                                    <span class="difficulty-label">Средне</span>
                                    <span class="difficulty-desc">Опытным кулинарам</span>
                                </div>
                            </label>
                            
                            <label class="difficulty-option">
                                <input type="radio" name="difficulty" value="hard"
                                       {{ old('difficulty') == 'hard' ? 'checked' : '' }}>
                                <div class="difficulty-card">
                                    <div class="difficulty-icon hard">
                                        <i class="fas fa-grin-tongue"></i>
                                    </div>
                                    <span class="difficulty-label">Сложно</span>
                                    <span class="difficulty-desc">Для профи</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="cooking_time" class="form-label">
                            <i class="fas fa-clock"></i> Время приготовления *
                        </label>
                        <div class="input-with-unit">
                            <input type="number" 
                                   id="cooking_time" 
                                   name="cooking_time" 
                                   class="form-control"
                                   value="{{ old('cooking_time', 30) }}"
                                   min="1"
                                   max="999"
                                   required>
                            <span class="input-unit">минут</span>
                        </div>
                        <div class="time-slider">
                            <input type="range" min="5" max="240" value="{{ old('cooking_time', 30) }}" 
                                   class="time-slider-input">
                            <div class="time-markers">
                                <span>5 мин</span>
                                <span>60 мин</span>
                                <span>120 мин</span>
                                <span>240 мин</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="servings" class="form-label">
                            <i class="fas fa-users"></i> Количество порций *
                        </label>
                        <div class="servings-control">
                            <button type="button" class="servings-btn minus" onclick="changeServings(-1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" 
                                   id="servings" 
                                   name="servings" 
                                   class="form-control servings-input"
                                   value="{{ old('servings', 4) }}"
                                   min="1"
                                   max="50"
                                   required>
                            <button type="button" class="servings-btn plus" onclick="changeServings(1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="servings-hint" id="servingsHint"></div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-next" onclick="nextStep()">
                        Далее: Ингредиенты <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Шаг 2: Ингредиенты -->
            <div class="form-step" id="step2">
                <div class="step-header">
                    <h2><i class="fas fa-shopping-basket"></i> Ингредиенты</h2>
                    <p>Укажите все необходимые продукты</p>
                </div>

                <div class="ingredients-container">
                    <div class="ingredients-editor">
                        <label for="ingredients" class="form-label">
                            <i class="fas fa-list-ul"></i> Список ингредиентов *
                        </label>
                        <div class="editor-toolbar">
                            <button type="button" class="toolbar-btn" onclick="addIngredientLine('- ')">
                                <i class="fas fa-minus"></i> Добавить пункт
                            </button>
                            <button type="button" class="toolbar-btn" onclick="addIngredientLine('1. ')">
                                <i class="fas fa-list-ol"></i> Нумерованный список
                            </button>
                            <button type="button" class="toolbar-btn" onclick="addIngredientLine('• ')">
                                <i class="fas fa-circle"></i> Маркированный список
                            </button>
                        </div>
                        <textarea id="ingredients" 
                                  name="ingredients" 
                                  class="form-control ingredients-textarea"
                                  rows="10"
                                  placeholder="Введите каждый ингредиент с новой строки. Например:
- 500 г куриного филе
- 2 средние луковицы
- 3 зубчика чеснока
- Соль и перец по вкусу
- 2 ст. ложки растительного масла"
                                  required>{{ old('ingredients') }}</textarea>
                        
                        <div class="ingredients-preview">
                            <h4><i class="fas fa-eye"></i> Предпросмотр:</h4>
                            <div id="ingredientsPreview" class="preview-content"></div>
                        </div>
                    </div>

                    <div class="ingredients-tips">
                        <h4><i class="fas fa-lightbulb"></i> Советы:</h4>
                        <ul>
                            <li>Указывайте точные количества (граммы, штуки, ложки)</li>
                            <li>Начинайте каждый пункт с дефиса или цифры</li>
                            <li>Указывайте состояние продуктов (нарезанные, очищенные)</li>
                            <li>Добавляйте альтернативные ингредиенты</li>
                            <li>Указывайте "по вкусу" для соли, перца, специй</li>
                        </ul>
                        
                        <div class="ingredient-examples">
                            <h5>Примеры правильного оформления:</h5>
                            <code>- 500 г куриного филе (нарезать кубиками)</code><br>
                            <code>- 2 средние луковицы (мелко нарезать)</code><br>
                            <code>- 3 зубчика чеснока (раздавить)</code><br>
                            <code>- Соль и перец по вкусу</code>
                        </div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-outline" onclick="prevStep()">
                        <i class="fas fa-arrow-left"></i> Назад
                    </button>
                    <button type="button" class="btn btn-next" onclick="nextStep()">
                        Далее: Приготовление <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Шаг 3: Приготовление -->
            <div class="form-step" id="step3">
                <div class="step-header">
                    <h2><i class="fas fa-list-ol"></i> Способ приготовления</h2>
                    <p>Опишите шаги приготовления по порядку</p>
                </div>

                <div class="instructions-container">
                    <div class="instructions-editor">
                        <label for="instructions" class="form-label">
                            <i class="fas fa-mortar-pestle"></i> Пошаговая инструкция *
                        </label>
                        <div class="editor-toolbar">
                            <button type="button" class="toolbar-btn" onclick="addInstructionStep()">
                                <i class="fas fa-plus"></i> Добавить шаг
                            </button>
                            <button type="button" class="toolbar-btn" onclick="addInstructionLine('🔥 ')">
                                <i class="fas fa-fire"></i> Важный момент
                            </button>
                            <button type="button" class="toolbar-btn" onclick="addInstructionLine('⏱️ ')">
                                <i class="fas fa-stopwatch"></i> Таймер
                            </button>
                            <button type="button" class="toolbar-btn" onclick="addInstructionLine('💡 ')">
                                <i class="fas fa-lightbulb"></i> Совет
                            </button>
                        </div>
                        <textarea id="instructions" 
                                  name="instructions" 
                                  class="form-control instructions-textarea"
                                  rows="12"
                                  placeholder="Опишите каждый шаг с новой строки, начиная с номера. Например:
1. Подготовьте все ингредиенты. Нарежьте куриное филе кубиками.
2. Разогрейте сковороду с растительным маслом на среднем огне.
3. Обжарьте лук и чеснок до золотистого цвета (2-3 минуты).
4. Добавьте курицу и обжаривайте 10 минут, периодически помешивая.
5. Посолите, поперчите по вкусу. Подавайте с гарниром."
                                  required>{{ old('instructions') }}</textarea>
                        
                        <div class="instructions-preview">
                            <h4><i class="fas fa-eye"></i> Предпросмотр:</h4>
                            <div id="instructionsPreview" class="preview-content"></div>
                        </div>
                    </div>

                    <div class="instructions-tips">
                        <h4><i class="fas fa-graduation-cap"></i> Как писать хорошие инструкции:</h4>
                        <ul>
                            <li>Начинайте каждый шаг с новой строки и номера</li>
                            <li>Указывайте точное время приготовления</li>
                            <li>Описывайте температуру и мощность огня</li>
                            <li>Добавляйте визуальные подсказки ("до золотистой корочки")</li>
                            <li>Включайте советы и предупреждения</li>
                            <li>Указывайте, как проверить готовность</li>
                        </ul>
                        
                        <div class="cooking-tips">
                            <h5>Полезные фразы:</h5>
                            <code>"Доведите до кипения на сильном огне"</code><br>
                            <code>"Тушите под крышкой 20 минут на медленном огне"</code><br>
                            <code>"Обжаривайте до золотистой корочки"</code><br>
                            <code>"Проверьте готовность деревянной палочкой"</code>
                        </div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn btn-outline" onclick="prevStep()">
                        <i class="fas fa-arrow-left"></i> Назад
                    </button>
                    <button type="button" class="btn btn-next" onclick="nextStep()">
                        Далее: Завершение <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Шаг 4: Завершение -->
            <div class="form-step" id="step4">
                <div class="step-header">
                    <h2><i class="fas fa-camera"></i> Завершение</h2>
                    <p>Добавьте фотографию и сохраните рецепт</p>
                </div>

                <div class="completion-container">
                    <div class="photo-upload-section">
                        <label class="form-label">
                            <i class="fas fa-images"></i> Фотография блюда
                            <span class="optional">(необязательно)</span>
                        </label>
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-content" id="uploadContent">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <h3>Перетащите сюда фотографию</h3>
                                <p>или нажмите для выбора файла</p>
                                <span class="upload-formats">JPG, PNG, GIF • до 5 MB</span>
                                <input type="file" 
                                       id="image" 
                                       name="image" 
                                       accept="image/*"
                                       class="file-input">
                            </div>
                            <div class="image-preview" id="imagePreview" style="display: none;">
                                <img id="previewImage" src="" alt="Предпросмотр">
                                <div class="preview-actions">
                                    <button type="button" class="preview-btn" onclick="rotateImage(-90)">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    <button type="button" class="preview-btn" onclick="rotateImage(90)">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                    <button type="button" class="preview-btn delete" onclick="removeImage()">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="photo-tips">
                            <h5><i class="fas fa-tips"></i> Советы по фотографии:</h5>
                            <ul>
                                <li>Снимайте при хорошем освещении</li>
                                <li>Используйте нейтральный фон</li>
                                <li>Покажите готовое блюдо крупным планом</li>
                                <li>Добавьте украшения (зелень, соус)</li>
                                <li>Сделайте несколько ракурсов</li>
                            </ul>
                        </div>
                    </div>

                    <div class="recipe-summary">
                        <h4><i class="fas fa-clipboard-check"></i> Сводка рецепта</h4>
                        <div class="summary-card">
                            <div class="summary-item">
                                <span class="summary-label">Название:</span>
                                <span id="summaryTitle" class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Категория:</span>
                                <span id="summaryCategory" class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Сложность:</span>
                                <span id="summaryDifficulty" class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Время:</span>
                                <span id="summaryTime" class="summary-value">- минут</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Порции:</span>
                                <span id="summaryServings" class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Ингредиентов:</span>
                                <span id="summaryIngredients" class="summary-value">-</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Шагов:</span>
                                <span id="summarySteps" class="summary-value">-</span>
                            </div>
                        </div>
                        
                        <div class="publish-info">
                            <div class="info-card {{ auth()->user()->is_admin ? 'admin' : 'user' }}">
                                <i class="fas fa-{{ auth()->user()->is_admin ? 'crown' : 'clock' }}"></i>
                                <div>
                                    <h5>
                                        @if(auth()->user()->is_admin)
                                            Рецепт будет опубликован сразу
                                        @else
                                            Рецепт отправится на модерацию
                                        @endif
                                    </h5>
                                    <p>
                                        @if(auth()->user()->is_admin)
                                            Как администратор, вы можете публиковать рецепты без проверки
                                        @else
                                            Администратор проверит ваш рецепт перед публикацией (обычно в течение 24 часов)
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="step-actions final-actions">
                    <button type="button" class="btn btn-outline" onclick="prevStep()">
                        <i class="fas fa-arrow-left"></i> Назад
                    </button>
                    <button type="submit" class="btn btn-primary btn-publish">
                        <i class="fas fa-paper-plane"></i> Опубликовать рецепт
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Основные стили */
.create-recipe-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Заголовок */
.page-header {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    padding: 40px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.header-content h1 {
    font-size: 2.8rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    max-width: 600px;
}

.header-illustration {
    display: flex;
    gap: 20px;
    font-size: 3rem;
    opacity: 0.7;
}

/* Прогресс бар */
.progress-bar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 40px;
    position: relative;
}

.progress-bar::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 3px;
    background: #e0e0e0;
    z-index: 1;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
}

.progress-step.active .step-number {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
    transform: scale(1.1);
}

.progress-step.active .step-label {
    color: #e74c3c;
    font-weight: bold;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: 3px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-bottom: 10px;
    transition: all 0.3s;
}

.step-label {
    font-size: 0.9rem;
    color: #666;
    text-align: center;
    max-width: 100px;
}

/* Контейнер формы */
.recipe-form-container {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 50px;
}

/* Шаги формы */
.form-step {
    padding: 40px;
    display: none;
}

.form-step.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.step-header {
    margin-bottom: 40px;
    text-align: center;
}

.step-header h2 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.step-header p {
    color: #7f8c8d;
    font-size: 1.1rem;
}

/* Сетка формы */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.1rem;
}

.form-label .optional {
    font-size: 0.9rem;
    color: #7f8c8d;
    font-weight: normal;
    margin-left: 5px;
}

.form-control {
    width: 100%;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s;
    background: #f8f9fa;
}

.form-control:focus {
    border-color: #e74c3c;
    background: white;
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.1);
    outline: none;
}

.form-hint {
    margin-top: 8px;
    font-size: 0.9rem;
    color: #7f8c8d;
}

/* Кнопки сложности */
.difficulty-buttons {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.difficulty-option input[type="radio"] {
    display: none;
}

.difficulty-card {
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
}

.difficulty-option input[type="radio"]:checked + .difficulty-card {
    border-color: #e74c3c;
    background: #fff5f5;
    transform: translateY(-5px);
}

.difficulty-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 1.5rem;
}

.difficulty-icon.easy {
    background: #d4edda;
    color: #155724;
}

.difficulty-icon.medium {
    background: #fff3cd;
    color: #856404;
}

.difficulty-icon.hard {
    background: #f8d7da;
    color: #721c24;
}

.difficulty-label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
}

.difficulty-desc {
    font-size: 0.9rem;
    color: #7f8c8d;
}

/* Время приготовления */
.input-with-unit {
    position: relative;
}

.input-with-unit .input-unit {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #7f8c8d;
    font-weight: 500;
}

.time-slider {
    margin-top: 20px;
}

.time-slider-input {
    width: 100%;
    height: 6px;
    -webkit-appearance: none;
    background: #e0e0e0;
    border-radius: 3px;
    outline: none;
}

.time-slider-input::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #e74c3c;
    cursor: pointer;
    border: 3px solid white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.time-markers {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
    font-size: 0.9rem;
    color: #7f8c8d;
}

/* Порции */
.servings-control {
    display: flex;
    align-items: center;
    gap: 15px;
}

.servings-btn {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #f8f9fa;
    border: 2px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1.2rem;
    color: #2c3e50;
}

.servings-btn:hover {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
}

.servings-input {
    text-align: center;
    font-size: 1.5rem;
    font-weight: bold;
}

.servings-hint {
    margin-top: 10px;
    padding: 10px;
    background: #e8f4fc;
    border-radius: 5px;
    color: #2c3e50;
    font-size: 0.9rem;
}

/* Ингредиенты и инструкции */
.ingredients-container,
.instructions-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

@media (max-width: 768px) {
    .ingredients-container,
    .instructions-container {
        grid-template-columns: 1fr;
    }
}

.editor-toolbar {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.toolbar-btn {
    padding: 10px 15px;
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.toolbar-btn:hover {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
}

.ingredients-textarea,
.instructions-textarea {
    font-family: 'Courier New', monospace;
    line-height: 1.6;
    white-space: pre-wrap;
}

.ingredients-preview,
.instructions-preview {
    margin-top: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.preview-content {
    padding: 15px;
    background: white;
    border-radius: 5px;
    max-height: 200px;
    overflow-y: auto;
}

.ingredients-tips,
.instructions-tips {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.ingredients-tips h4,
.instructions-tips h4 {
    margin-bottom: 15px;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ingredients-tips ul,
.instructions-tips ul {
    list-style: none;
    padding: 0;
}

.ingredients-tips li,
.instructions-tips li {
    padding: 8px 0;
    padding-left: 25px;
    position: relative;
}

.ingredients-tips li::before,
.instructions-tips li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #27ae60;
    font-weight: bold;
}

.ingredient-examples,
.cooking-tips {
    margin-top: 20px;
    padding: 15px;
    background: white;
    border-radius: 5px;
    border-left: 4px solid #e74c3c;
}

.ingredient-examples code,
.cooking-tips code {
    display: inline-block;
    margin: 5px 0;
    padding: 5px 10px;
    background: #f8f9fa;
    border-radius: 3px;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
}

/* Загрузка фотографии */
.completion-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

@media (max-width: 768px) {
    .completion-container {
        grid-template-columns: 1fr;
    }
}

.upload-area {
    border: 3px dashed #e0e0e0;
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.upload-area:hover {
    border-color: #e74c3c;
    background: #fff5f5;
}

.upload-content {
    color: #7f8c8d;
}

.upload-content i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #bdc3c7;
}

.upload-content h3 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.upload-formats {
    display: block;
    margin-top: 10px;
    font-size: 0.9rem;
    color: #95a5a6;
}

.file-input {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.image-preview {
    position: relative;
    width: 100%;
}

#previewImage {
    width: 100%;
    max-height: 250px;
    object-fit: cover;
    border-radius: 10px;
}

.preview-actions {
    position: absolute;
    bottom: 15px;
    right: 15px;
    display: flex;
    gap: 10px;
}

.preview-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.preview-btn:hover {
    background: rgba(231, 76, 60, 0.9);
}

.preview-btn.delete:hover {
    background: #c0392b;
}

.photo-tips {
    margin-top: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

/* Сводка рецепта */
.recipe-summary h4 {
    margin-bottom: 20px;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 10px;
}

.summary-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-label {
    color: #7f8c8d;
    font-weight: 500;
}

.summary-value {
    color: #2c3e50;
    font-weight: 600;
}

.publish-info {
    margin-top: 30px;
}

.info-card {
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.info-card.admin {
    background: #d4edda;
    border-left: 4px solid #28a745;
}

.info-card.user {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
}

.info-card i {
    font-size: 2rem;
}

.info-card h5 {
    margin-bottom: 5px;
    color: #2c3e50;
}

.info-card p {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
}

/* Кнопки навигации */
.step-actions {
    display: flex;
    justify-content: space-between;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
    margin-top: 30px;
}

.final-actions {
    justify-content: flex-end;
    gap: 20px;
}

.btn {
    padding: 15px 30px;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
    border: none;
    text-decoration: none;
}

.btn-outline {
    background: white;
    color: #e74c3c;
    border: 2px solid #e74c3c;
}

.btn-outline:hover {
    background: #e74c3c;
    color: white;
}

.btn-next,
.btn-publish {
    background: #e74c3c;
    color: white;
    border: 2px solid #e74c3c;
}

.btn-next:hover,
.btn-publish:hover {
    background: #c0392b;
    border-color: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

/* Уведомления */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from { transform: translateX(-20px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.alert i {
    font-size: 2rem;
    margin-top: 5px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

/* Адаптивность */
@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        text-align: center;
        gap: 30px;
    }
    
    .header-content h1 {
        font-size: 2rem;
    }
    
    .header-illustration {
        order: -1;
    }
    
    .progress-bar {
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .difficulty-buttons {
        grid-template-columns: 1fr;
    }
    
    .form-step {
        padding: 20px;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .step-actions {
        flex-direction: column;
        gap: 15px;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Управление шагами формы
let currentStep = 1;
const totalSteps = 4;

function showStep(step) {
    // Скрываем все шаги
    document.querySelectorAll('.form-step').forEach(el => {
        el.classList.remove('active');
    });
    
    // Показываем нужный шаг
    document.getElementById(`step${step}`).classList.add('active');
    
    // Обновляем прогресс бар
    document.querySelectorAll('.progress-step').forEach((el, index) => {
        if (index + 1 <= step) {
            el.classList.add('active');
        } else {
            el.classList.remove('active');
        }
    });
    
    currentStep = step;
}

function nextStep() {
    if (currentStep < totalSteps) {
        // Валидация перед переходом
        if (validateStep(currentStep)) {
            showStep(currentStep + 1);
            updateSummary();
        }
    }
}

function prevStep() {
    if (currentStep > 1) {
        showStep(currentStep - 1);
    }
}

function validateStep(step) {
    switch(step) {
        case 1:
            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const category = document.getElementById('category_id').value;
            const difficulty = document.querySelector('input[name="difficulty"]:checked');
            
            if (!title) {
                alert('Пожалуйста, введите название рецепта');
                document.getElementById('title').focus();
                return false;
            }
            
            if (!description) {
                alert('Пожалуйста, введите описание рецепта');
                document.getElementById('description').focus();
                return false;
            }
            
            if (!category) {
                alert('Пожалуйста, выберите категорию');
                return false;
            }
            
            if (!difficulty) {
                alert('Пожалуйста, выберите сложность');
                return false;
            }
            
            return true;
            
        case 2:
            const ingredients = document.getElementById('ingredients').value.trim();
            if (!ingredients) {
                alert('Пожалуйста, введите ингредиенты');
                document.getElementById('ingredients').focus();
                return false;
            }
            return true;
            
        case 3:
            const instructions = document.getElementById('instructions').value.trim();
            if (!instructions) {
                alert('Пожалуйста, введите инструкции приготовления');
                document.getElementById('instructions').focus();
                return false;
            }
            return true;
            
        default:
            return true;
    }
}

// Управление порциями
function changeServings(change) {
    const input = document.getElementById('servings');
    let value = parseInt(input.value) + change;
    
    if (value < 1) value = 1;
    if (value > 50) value = 50;
    
    input.value = value;
    updateServingsHint(value);
}

function updateServingsHint(servings) {
    const hints = [
        "Для одного человека",
        "Для пары",
        "Для семьи",
        "Для компании друзей",
        "Для большого застолья"
    ];
    
    let hint;
    if (servings === 1) hint = hints[0];
    else if (servings <= 2) hint = hints[1];
    else if (servings <= 4) hint = hints[2];
    else if (servings <= 8) hint = hints[3];
    else hint = hints[4];
    
    document.getElementById('servingsHint').textContent = hint;
}

// Слайдер времени
const timeSlider = document.querySelector('.time-slider-input');
const timeInput = document.getElementById('cooking_time');

if (timeSlider && timeInput) {
    timeSlider.addEventListener('input', function() {
        timeInput.value = this.value;
    });
    
    timeInput.addEventListener('input', function() {
        timeSlider.value = this.value;
    });
}

// Предпросмотр ингредиентов
const ingredientsTextarea = document.getElementById('ingredients');
const ingredientsPreview = document.getElementById('ingredientsPreview');

function updateIngredientsPreview() {
    const text = ingredientsTextarea.value;
    let html = '<ul>';
    
    text.split('\n').forEach(line => {
        const trimmed = line.trim();
        if (trimmed) {
            // Очищаем от маркеров списка
            const cleanLine = trimmed.replace(/^[-•*\d.]+\s*/, '');
            if (cleanLine) {
                html += `<li>${cleanLine}</li>`;
            }
        }
    });
    
    html += '</ul>';
    ingredientsPreview.innerHTML = html;
}

ingredientsTextarea.addEventListener('input', updateIngredientsPreview);

// Предпросмотр инструкций
const instructionsTextarea = document.getElementById('instructions');
const instructionsPreview = document.getElementById('instructionsPreview');

function updateInstructionsPreview() {
    const text = instructionsTextarea.value;
    let html = '<ol>';
    
    text.split('\n').forEach(line => {
        const trimmed = line.trim();
        if (trimmed) {
            // Очищаем от номеров шагов
            const cleanLine = trimmed.replace(/^\d+[\.\)]\s*/, '');
            if (cleanLine) {
                html += `<li>${cleanLine}</li>`;
            }
        }
    });
    
    html += '</ol>';
    instructionsPreview.innerHTML = html;
}

instructionsTextarea.addEventListener('input', updateInstructionsPreview);

// Вспомогательные функции для редактора
function addIngredientLine(prefix) {
    const textarea = ingredientsTextarea;
    const cursorPos = textarea.selectionStart;
    const text = textarea.value;
    const before = text.substring(0, cursorPos);
    const after = text.substring(cursorPos);
    
    textarea.value = before + '\n' + prefix + after;
    textarea.focus();
    textarea.setSelectionRange(cursorPos + prefix.length + 1, cursorPos + prefix.length + 1);
    updateIngredientsPreview();
}

function addInstructionStep() {
    const textarea = instructionsTextarea;
    const lines = textarea.value.split('\n').filter(line => line.trim());
    const nextNumber = lines.length + 1;
    
    textarea.value += (textarea.value ? '\n' : '') + `${nextNumber}. `;
    textarea.focus();
    updateInstructionsPreview();
}

function addInstructionLine(prefix) {
    const textarea = instructionsTextarea;
    const cursorPos = textarea.selectionStart;
    const text = textarea.value;
    const before = text.substring(0, cursorPos);
    const after = text.substring(cursorPos);
    
    textarea.value = before + '\n' + prefix + after;
    textarea.focus();
    textarea.setSelectionRange(cursorPos + prefix.length + 1, cursorPos + prefix.length + 1);
    updateInstructionsPreview();
}

// Загрузка изображения
const uploadArea = document.getElementById('uploadArea');
const uploadContent = document.getElementById('uploadContent');
const imagePreview = document.getElementById('imagePreview');
const previewImage = document.getElementById('previewImage');
const fileInput = document.querySelector('.file-input');

let rotation = 0;

uploadArea.addEventListener('click', () => fileInput.click());
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#e74c3c';
    uploadArea.style.background = '#fff5f5';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#e0e0e0';
    uploadArea.style.background = '';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#e0e0e0';
    uploadArea.style.background = '';
    
    if (e.dataTransfer.files.length) {
        handleImageFile(e.dataTransfer.files[0]);
    }
});

fileInput.addEventListener('change', (e) => {
    if (e.target.files.length) {
        handleImageFile(e.target.files[0]);
    }
});

function handleImageFile(file) {
    if (!file.type.match('image.*')) {
        alert('Пожалуйста, выберите изображение');
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert('Изображение должно быть меньше 5MB');
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        previewImage.src = e.target.result;
        uploadContent.style.display = 'none';
        imagePreview.style.display = 'block';
        rotation = 0;
    };
    reader.readAsDataURL(file);
}

function rotateImage(degrees) {
    rotation += degrees;
    previewImage.style.transform = `rotate(${rotation}deg)`;
}

function removeImage() {
    previewImage.src = '';
    uploadContent.style.display = 'block';
    imagePreview.style.display = 'none';
    fileInput.value = '';
    rotation = 0;
}

// Обновление сводки
function updateSummary() {
    // Название
    const title = document.getElementById('title').value || '-';
    document.getElementById('summaryTitle').textContent = title;
    
    // Категория
    const categorySelect = document.getElementById('category_id');
    const categoryText = categorySelect.selectedOptions[0]?.text || '-';
    document.getElementById('summaryCategory').textContent = categoryText;
    
    // Сложность
    const difficulty = document.querySelector('input[name="difficulty"]:checked');
    document.getElementById('summaryDifficulty').textContent = 
        difficulty ? difficulty.value === 'easy' ? 'Легко' : 
                    difficulty.value === 'medium' ? 'Средне' : 'Сложно' : '-';
    
    // Время
    const time = document.getElementById('cooking_time').value || '0';
    document.getElementById('summaryTime').textContent = `${time} минут`;
    
    // Порции
    const servings = document.getElementById('servings').value || '0';
    document.getElementById('summaryServings').textContent = `${servings} порций`;
    
    // Ингредиенты
    const ingredients = document.getElementById('ingredients').value;
    const ingredientCount = ingredients ? ingredients.split('\n').filter(line => line.trim()).length : 0;
    document.getElementById('summaryIngredients').textContent = `${ingredientCount} шт`;
    
    // Шаги
    const instructions = document.getElementById('instructions').value;
    const stepCount = instructions ? instructions.split('\n').filter(line => line.trim()).length : 0;
    document.getElementById('summarySteps').textContent = `${stepCount} шагов`;
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
    updateServingsHint(4);
    updateIngredientsPreview();
    updateInstructionsPreview();
    
    // Слушатели для обновления сводки
    document.getElementById('title').addEventListener('input', updateSummary);
    document.getElementById('category_id').addEventListener('change', updateSummary);
    document.querySelectorAll('input[name="difficulty"]').forEach(radio => {
        radio.addEventListener('change', updateSummary);
    });
    document.getElementById('cooking_time').addEventListener('input', updateSummary);
    document.getElementById('servings').addEventListener('input', updateSummary);
    document.getElementById('ingredients').addEventListener('input', updateSummary);
    document.getElementById('instructions').addEventListener('input', updateSummary);
    
    // Валидация формы при отправке
    document.getElementById('recipeForm').addEventListener('submit', function(e) {
        for (let step = 1; step <= totalSteps; step++) {
            if (!validateStep(step)) {
                e.preventDefault();
                showStep(step);
                alert('Пожалуйста, заполните все обязательные поля');
                return;
            }
        }
    });
});
</script>
@endsection