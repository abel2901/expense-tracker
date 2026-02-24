expense-tracker/
│
├── src/
│   ├── Domain/
│   │   ├── Entity/
│   │   │   └── Expense.php
│   │   ├── Repository/
│   │   │   └── ExpenseRepositoryInterface.php
│   │   └── ValueObject/
│   │       └── Money.php
│   │
│   ├── Application/
│   │   ├── UseCase/
│   │   │   ├── CreateExpenseUseCase.php
│   │   │   ├── ListExpensesUseCase.php
│   │   │   └── DeleteExpenseUseCase.php
│   │   └── DTO/
│   │       └── ExpenseDTO.php
│   │
│   ├── Infrastructure/
│   │   ├── Persistence/
│   │   │   └── MysqlExpenseRepository.php
│   │   └── Database/
│   │       └── Connection.php
│   │
│   └── Interface/
│       └── Http/
│           ├── Controller/
│           │   └── ExpenseController.php
│           └── Routes.php
│
├── public/
│   └── index.php
│
├── composer.json
└── .env