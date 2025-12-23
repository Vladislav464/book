@extends('layouts.app')

@section('title', 'О проекте - Вкусная книга')

@section('content')
    <div class="about-page">
        <!-- Герой-секция -->
        <section class="about-hero" style="background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; padding: 4rem 2rem; border-radius: var(--border-radius); text-align: center; margin-bottom: 3rem;">
            <h1 style="font-size: 3rem; margin-bottom: 1rem;">Вкусная книга</h1>
            <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto;">Кулинарное сообщество, где каждый может делиться своими рецептами и находить вдохновение для новых кулинарных подвигов</p>
        </section>

        <!-- О проекте -->
        <section class="about-content" style="background: white; padding: 3rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow); margin-bottom: 3rem;">
            <h2 class="section-title">Наша миссия</h2>
            <div class="about-text" style="font-size: 1.1rem; line-height: 1.8;">
                <p>Мы создали «Вкусную книгу» чтобы объединить любителей готовить со всего мира. Наша цель — сделать приготовление пищи доступным, интересным и вдохновляющим занятием для всех.</p>
                
                <p>Здесь вы найдете тысячи проверенных рецептов от домашних кулинаров и профессиональных поваров. От простых будничных блюд до сложных кулинарных шедевров для особых случаев.</p>
                
                <p>Мы верим, что вкусная еда — это не только удовольствие, но и способ выразить заботу о близких, сохранить семейные традиции и открыть новые культурные горизонты.</p>
            </div>
        </section>

        <!-- Преимущества -->
        <section class="features" style="margin-bottom: 3rem;">
            <h2 class="section-title">Почему выбирают нас</h2>
            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <div class="feature-card" style="background: white; padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow); text-align: center;">
                    <div class="feature-icon" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;">Сообщество</h3>
                    <p>Присоединяйтесь к нашему дружному сообществу кулинаров, делитесь опытом и получайте обратную связь</p>
                </div>
                
                <div class="feature-card" style="background: white; padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow); text-align: center;">
                    <div class="feature-icon" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;">Обмен рецептами</h3>
                    <p>Публикуйте свои уникальные рецепты и находите вдохновение в кулинарных идеях других участников</p>
                </div>
                
                <div class="feature-card" style="background: white; padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow); text-align: center;">
                    <div class="feature-icon" style="font-size: 3rem; color: var(--success-color); margin-bottom: 1rem;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;">Планирование</h3>
                    <p>Создавайте планы питания на неделю, составляйте списки покупок и организуйте свой кулинарный процесс</p>
                </div>
            </div>
        </section>

        <!-- Команда -->
        <section class="team" style="background: var(--light-color); padding: 3rem; border-radius: var(--border-radius); margin-bottom: 3rem;">
            <h2 class="section-title">Наша команда</h2>
            <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div class="team-member" style="text-align: center;">
                    <div class="member-avatar" style="width: 150px; height: 150px; border-radius: 50%; background: var(--primary-color); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        <i class="fas fa-user-chef"></i>
                    </div>
                    <h3 style="color: var(--secondary-color);">Анна Петрова</h3>
                    <p style="color: #666; margin-bottom: 0.5rem;">Главный редактор</p>
                    <p>Профессиональный повар с 15-летним опытом. Автор кулинарных бестселлеров.</p>
                </div>
                
                <div class="team-member" style="text-align: center;">
                    <div class="member-avatar" style="width: 150px; height: 150px; border-radius: 50%; background: var(--accent-color); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 style="color: var(--secondary-color);">Иван Сидоров</h3>
                    <p style="color: #666; margin-bottom: 0.5rem;">Технический директор</p>
                    <p>Разработчик с любовью к кулинарии. Создатель технологичной платформы проекта.</p>
                </div>
                
                <div class="team-member" style="text-align: center;">
                    <div class="member-avatar" style="width: 150px; height: 150px; border-radius: 50%; background: var(--success-color); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h3 style="color: var(--secondary-color);">Мария Иванова</h3>
                    <p style="color: #666; margin-bottom: 0.5rem;">Фуд1-фотограф</p>
                    <p>Профессиональный фотограф, специализирующийся на кулинарной фотографии.</p>
                </div>
            </div>
        </section>

        <!-- Контакты -->
        <section class="contact" style="background: white; padding: 3rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow);">
            <h2 class="section-title">Свяжитесь с нами</h2>
            <div class="contact-info" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div class="contact-item">
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;"><i class="fas fa-envelope"></i> Email</h3>
                    <p>info@tastybook.ru</p>
                    <p>support@tastybook.ru</p>
                </div>
                
                <div class="contact-item">
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;"><i class="fas fa-phone"></i> Телефон</h3>
                    <p>+7 (999) 123-45-67</p>
                    <p>+7 (495) 765-43-21</p>
                </div>
                
                <div class="contact-item">
                    <h3 style="color: var(--secondary-color); margin-bottom: 1rem;"><i class="fas fa-map-marker-alt"></i> Адрес</h3>
                    <p>Москва, ул. Кулинарная, 15</p>
                    <p>Санкт-Петербург, пр. Поварской, 28</p>
                </div>
            </div>
            
            <div class="social-links" style="text-align: center; margin-top: 2rem;">
                <h3 style="color: var(--secondary-color); margin-bottom: 1rem;">Мы в соцсетях</h3>
                <div style="display: flex; justify-content: center; gap: 1.5rem;">
                    <a href="#" style="font-size: 2rem; color: var(--primary-color);"><i class="fab fa-vk"></i></a>
                    <a href="#" style="font-size: 2rem; color: var(--accent-color);"><i class="fab fa-telegram"></i></a>
                    <a href="#" style="font-size: 2rem; color: #333;"><i class="fab fa-youtube"></i></a>
                    <a href="#" style="font-size: 2rem; color: #E1306C;"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </section>
    </div>
@endsection