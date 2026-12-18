-- Reference only: the tasks table this code expects (PostgreSQL).
-- The real schema lives in database/task_manager.sql (Member 6).
CREATE TABLE IF NOT EXISTS tasks (
    id          SERIAL PRIMARY KEY,
    user_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    category_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT,
    status      VARCHAR(20) NOT NULL DEFAULT 'Pending'
                CHECK (status IN ('Pending','In Progress','Completed')),
    priority    VARCHAR(10) NOT NULL DEFAULT 'Medium'
                CHECK (priority IN ('Low','Medium','High')),
    due_date    DATE,
    created_at  TIMESTAMP NOT NULL DEFAULT NOW()
);
