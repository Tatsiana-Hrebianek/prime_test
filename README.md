# Laravel GraphQL Test Project

Проект представляет собой тестовое задание с реализацией CRUD-операций через GraphQL (Lighthouse), авторизацией на Sanctum, логированием входов пользователей, экспортом данных в Excel и отправкой отчёта по e-mail.  
Инфраструктура развернута в Docker (nginx, PHP-FPM, MySQL).

## - Как запустить: 
cd docker
docker compose up -d --build
# в контейнере app 
docker exec -it laravel_app bash
composer install
cp .env.example .env
# настроить .env (DB host=db, DB credentials как в docker-compose) 
php artisan key:generate
php artisan migrate --seed

- GraphQL endpoint: `http://localhost:8080/graphql`
- Примеры запросов:
# Запрос списка пользователей (пагинация, сортировка): 
query {
  users(first: 5, orderBy: "name", orderDir: "desc") {
    data {
      id
      name
      email
      last_login_at
    }
    paginatorInfo {
      total
      currentPage
      lastPage
    }
  }
}

# Мутация добавления пользователя:
mutation {
  saveUser(input: { name: "Ivan Petrov", email: "ivan@example.com", password: "secret123" }) {
    id
    name
    email
  }
}

# Мутация обновления: 
mutation {
  saveUser(input: { id: 3, name: "New Name", email: "new@example.com" }) {
    id
    name
    email
  }
}

# Мутация удаления: 
mutation {
  deleteUser(id: 3)
}

# Мутация логина: 
mutation {
  login(email: "ivan@example.com", password: "secret123") {
    access_token
    token_type
    user {
      id
      name
      email
      last_login_at
    }
  }
}
- Экспорт в Excel: `php artisan users:export email@domain.com`
- Тест логина: GraphQL мутация `login`.