<?php

declare(strict_types=1);

Enum Priority: string
{
    case LOW = "low";
    case NORMAL = "normal";
    case HIGH = "high";
}

Enum Status: string
{
    case PENDING = "pending";
    case IN_PROGRESS = "in_progress";
    case COMPLETED = "completed";
}


final class Task
{
    private int $id;
    private string $title;
    private ?string $description;
    private Status $status;
    private Priority $priority;
    private DateTimeImmutable $createdAt;

    public function __construct(
        int $id,
        string $title,
        ?string $description,
        Priority $priority
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = Status::PENDING;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPriority(): Priority
    {
        return $this->priority;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function changeStatus(Status $status): void
    {
        if ($this->status === Status::PENDING && $status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task cannot be completed from pending status.");
        }
        
        if ($this->status === Status::IN_PROGRESS && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from in progress status.");
        }

        if ($this->status === Status::COMPLETED && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from completed status.");
        }
        
        if ($this->status === Status::COMPLETED && $status === Status::IN_PROGRESS) {
            throw new InvalidArgumentException("Task cannot be in progress from completed status.");
        }

        if ($this->status === Status::PENDING && $status === Status::PENDING) {
            throw new InvalidArgumentException("Task cannot be pending from pending status.");
        }

        if ($this->status === Status::IN_PROGRESS && $status === Status::IN_PROGRESS) {
            throw new InvalidArgumentException("Task cannot be in progress from in progress status.");
        }

        if ($this->status === Status::COMPLETED && $status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task cannot be completed from completed status.");
        }

        if ($this->status === Status::COMPLETED) {
            throw new InvalidArgumentException("Task is completed.");
        }

        if ($this->status === Status::PENDING && $status === Status::IN_PROGRESS) {
            $this->status = $status;
        }

        if ($this->status === Status::IN_PROGRESS && $status === Status::COMPLETED) {
            $this->status = $status;
        }
    }

    public function setPriority(Priority $priority): void
    {
        $this->priority = $priority;
    }
}

final class TaskManager
{
    /** @var list<Task> */
    private array $tasks = [];

    private int $nextId = 1;

    public function create(
        string $title,
        ?string $description = null,
        Priority $priority = Priority::NORMAL
    ): Task {
        if (trim($title) === "" || strlen($title) === 0) {
            throw new InvalidArgumentException("Title is required.");
        }

        $task = new Task(
            $this->nextId++,
            $title,
            $description,
            $priority
        );

        $this->tasks[] = $task;

        return $task;
    }

    public function changeStatus(int $id, Status $status): void
    {
        foreach ($this->tasks as $task) {
            if ($task->getId() === $id) {
                // Intentionally direct mutation; transition rules are incomplete.
                $task->changeStatus($status);

                return;
            }
        }

        throw new RuntimeException("Task not found.");
    }

    /** @return list<Task> */
    public function all(): array
    {
        return $this->tasks;
    }

    public function printAll(): void
    {
        foreach ($this->tasks as $task) {
            echo sprintf(
                "#%d [%s] %s (priority: %s)\n",
                $task->getId(),
                $task->getStatus()->value,
                $task->getTitle(),
                $task->getPriority()->value
            );
        }
    }
}

$manager = new TaskManager();

$first = $manager->create(
    "Review queue behavior",
    "Inspect state changes",
    Priority::HIGH
);

$manager->changeStatus($first->getId(), Status::IN_PROGRESS);

$manager->printAll();

echo $first->getId() . "\n";
echo $first->getTitle() . "\n";
echo $first->getDescription() . "\n";
echo $first->getPriority()->value . "\n";
echo $first->getStatus()->value . "\n";
echo $first->getCreatedAt()->format("Y-m-d H:i:s") . "\n";
echo $first->getCreatedAt()->format("Y-m-d H:i:s") . "\n";

exit;


