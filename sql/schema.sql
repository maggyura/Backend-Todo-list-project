SET NAMES utf8mb4;

CREATE TABLE statuses (
  idStatus INT NOT NULL AUTO_INCREMENT,
  Status VARCHAR(64) NOT NULL UNIQUE,
  PRIMARY KEY (idStatus)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
  idCategory INT NOT NULL AUTO_INCREMENT,
  Category VARCHAR(64) NOT NULL UNIQUE,
  PRIMARY KEY (idCategory)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE priorities (
  idPriority INT NOT NULL AUTO_INCREMENT,
  Priority VARCHAR(64) NOT NULL UNIQUE,
  PRIMARY KEY (idPriority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tags (
  idTag INT NOT NULL AUTO_INCREMENT,
  Tag VARCHAR(64) NOT NULL UNIQUE,
  PRIMARY KEY (idTag)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tasks (
  idTask INT NOT NULL AUTO_INCREMENT,
  Task VARCHAR(128) NOT NULL,
  Description VARCHAR(512) NULL,
  Deadline DATE NULL,
  CreatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CompletedAt DATETIME NULL,
  idStatus INT NOT NULL DEFAULT 1,
  idCategory INT NOT NULL,
  idPriority INT NOT NULL,
  PRIMARY KEY (idTask),
  FOREIGN KEY (idStatus) REFERENCES statuses(idStatus),
  FOREIGN KEY (idCategory) REFERENCES categories(idCategory),
  FOREIGN KEY (idPriority) REFERENCES priorities(idPriority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE task_tags (
  idTask INT NOT NULL,
  idTag INT NOT NULL,
  PRIMARY KEY (idTask, idTag),
  FOREIGN KEY (idTask) REFERENCES tasks(idTask) ON DELETE CASCADE,
  FOREIGN KEY (idTag) REFERENCES tags(idTag) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO statuses (idStatus, Status) VALUES
  (1, 'Pending'), (2, 'In Progress'), (3, 'Completed');

INSERT INTO priorities (idPriority, Priority) VALUES
  (1, 'Low'), (2, 'Medium'), (3, 'High');

INSERT INTO categories (idCategory, Category) VALUES
  (1, 'University related'), (2, 'Home chores'), (3, 'Extracurricular');

INSERT INTO tags (idTag, Tag) VALUES
  (1, 'exam'), (2, 'online'), (3, 'group work'), (4, 'quick');

INSERT INTO tasks (idTask, Task, Description, Deadline, CreatedAt, CompletedAt, idStatus, idCategory, idPriority) VALUES
  (1, 'Upload Step 4', 'Databases', '2026-12-24', '2026-12-15 10:00:00', NULL, 2, 3, 3),
  (2, 'wash dishes', 'mom will kill me', '2026-12-24', '2026-12-15 10:00:00', NULL, 2, 2, 2),
  (3, 'submit math notebook', 'exercises', '2026-12-21', '2026-12-15 10:00:00', '2026-12-20 12:00:00', 3, 1, 3),
  (4, 'Physics Lab Report', 'Write summary of the optics session', '2026-12-27', '2026-12-15 10:00:00', NULL, 2, 1, 3),
  (5, 'Clean the windows', 'Use the new spray in the kitchen', '2026-12-29', '2026-12-15 10:00:00', NULL, 2, 2, 1),
  (6, 'Volunteer meeting', 'Formula 1', '2026-12-25', '2026-12-15 10:00:00', NULL, 2, 3, 3),
  (7, 'French Essay', 'Topic is in notes', '2026-12-20', '2026-12-15 10:00:00', '2026-12-19 12:00:00', 3, 1, 3),
  (8, 'Buy groceries', 'Milk, eggs, bread and fruit', '2026-12-24', '2026-12-15 10:00:00', '2026-12-23 12:00:00', 3, 2, 2),
  (9, 'Clean my table', 'Sort the shelves above it', '2027-01-01', '2026-12-15 10:00:00', NULL, 2, 3, 1),
  (10, 'Math exam prep', 'Solve topics 4 to 6', '2026-12-28', '2026-12-15 10:00:00', NULL, 2, 1, 3),
  (11, 'Walk', 'Long walk in the park', '2026-12-24', '2026-12-15 10:00:00', '2026-12-23 12:00:00', 3, 2, 2),
  (12, 'Organize desk', 'Throw away old papers', '2026-12-23', '2026-12-15 10:00:00', NULL, 1, 2, 1),
  (13, 'Databases exam practice', 'Learn about MongoDB', '2026-12-24', '2026-12-15 10:00:00', NULL, 2, 3, 1);

INSERT INTO task_tags (idTask, idTag) VALUES
  (1, 2), (2, 4), (4, 3), (6, 3), (7, 2), (8, 4), (10, 1), (13, 1), (13, 2);
