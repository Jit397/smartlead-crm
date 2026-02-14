# SmartLead CRM - Entity Relationship Diagram

## Database Schema Overview

This document describes the database structure for the SmartLead CRM application.

## Tables

### 1. users
Stores user account information for authentication and authorization.

**Columns:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - Unique identifier for each user
- `name` (VARCHAR(100), NOT NULL)
  - User's full name
- `email` (VARCHAR(100), NOT NULL, UNIQUE)
  - User's email address (used for login)
  - Indexed for fast lookup
- `password` (VARCHAR(255), NOT NULL)
  - Hashed password using bcrypt
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
  - Account creation timestamp
- `updated_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)
  - Last account update timestamp

**Indexes:**
- PRIMARY KEY (`id`)
- UNIQUE INDEX (`email`)

### 2. leads
Stores lead/contact information managed by users.

**Columns:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
  - Unique identifier for each lead
- `user_id` (INT, NOT NULL, FOREIGN KEY)
  - References users.id
  - Links lead to the user who created it
  - CASCADE DELETE: When user is deleted, their leads are also deleted
- `name` (VARCHAR(100), NOT NULL)
  - Lead's full name
- `email` (VARCHAR(100), NOT NULL)
  - Lead's email address
  - Indexed for search performance
- `phone` (VARCHAR(20), NULLABLE)
  - Lead's phone number
- `company` (VARCHAR(100), NULLABLE)
  - Lead's company name
- `status` (ENUM('New', 'Contacted', 'Qualified', 'Converted'), DEFAULT 'New')
  - Current status in the sales pipeline
  - Indexed for filtering performance
- `source` (VARCHAR(50), NULLABLE)
  - Lead source (e.g., Website, Referral, Cold Call)
- `notes` (TEXT, NULLABLE)
  - Additional notes about the lead
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
  - Lead creation timestamp
- `updated_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)
  - Last lead update timestamp

**Indexes:**
- PRIMARY KEY (`id`)
- INDEX (`user_id`)
- INDEX (`status`)
- INDEX (`email`)

## Relationships

### users → leads (One-to-Many)
- **Type:** One user can have many leads
- **Cardinality:** 1:N
- **Relationship:**
  - users.id (Primary Key) → leads.user_id (Foreign Key)
- **Constraint:**
  - ON DELETE CASCADE: When a user is deleted, all their leads are automatically deleted
  - ON UPDATE CASCADE: If user_id changes, leads are updated accordingly

## Visual ER Diagram

```
┌──────────────────────────────┐
│         users                │
├──────────────────────────────┤
│ 🔑 id (PK)                   │
│ 📝 name                      │
│ 📧 email (UNIQUE)            │
│ 🔒 password                  │
│ 📅 created_at                │
│ 📅 updated_at                │
└──────────────────────────────┘
         │
         │ 1
         │
         │ has many
         │
         │ N
         ▼
┌──────────────────────────────┐
│         leads                │
├──────────────────────────────┤
│ 🔑 id (PK)                   │
│ 🔗 user_id (FK)              │───┐
│ 📝 name                      │   │
│ 📧 email                     │   │ References
│ 📞 phone                     │   │
│ 🏢 company                   │   │
│ 📊 status (ENUM)             │   │
│ 🎯 source                    │   │
│ 📄 notes                     │   │
│ 📅 created_at                │   │
│ 📅 updated_at                │   │
└──────────────────────────────┘   │
         ▲                         │
         └─────────────────────────┘
```

## Status Enum Values

The `leads.status` field uses the following predefined values:

1. **New**: Freshly added lead, not yet contacted
2. **Contacted**: Lead has been contacted at least once
3. **Qualified**: Lead has been qualified as a potential customer
4. **Converted**: Lead has been successfully converted to a customer

## Data Integrity Rules

1. **Email Uniqueness**: Each user must have a unique email address
2. **Cascade Delete**: When a user is deleted, all their leads are deleted
3. **NOT NULL Constraints**: Critical fields (name, email, password, user_id) cannot be null
4. **Foreign Key Constraint**: leads.user_id must reference a valid users.id
5. **Default Values**: 
   - status defaults to 'New'
   - Timestamps are automatically managed

## Indexing Strategy

### Performance Optimization

1. **users.email**: Unique index for fast login lookups
2. **leads.user_id**: Index for efficient joins and user-specific queries
3. **leads.status**: Index for fast filtering by status
4. **leads.email**: Index for search functionality

## Query Optimization Examples

### Get all leads for a user (optimized with index)
```sql
SELECT * FROM leads WHERE user_id = ? ORDER BY created_at DESC;
```
Uses index: `leads.user_id`

### Filter leads by status (optimized with index)
```sql
SELECT * FROM leads WHERE user_id = ? AND status = 'Qualified';
```
Uses indexes: `leads.user_id`, `leads.status`

### Analytics query
```sql
SELECT status, COUNT(*) as count 
FROM leads 
WHERE user_id = ? 
GROUP BY status;
```
Uses index: `leads.user_id`, `leads.status`

## Database Engine

- **Engine**: InnoDB
- **Character Set**: utf8mb4
- **Collation**: utf8mb4_unicode_ci

InnoDB is chosen for:
- ACID compliance
- Foreign key support
- Row-level locking
- Crash recovery
- Better performance for read-write workloads

## Future Enhancements

Potential schema improvements for future versions:

1. **Activities Table**: Track interactions with leads
2. **Tags Table**: Add tags/labels to leads
3. **Companies Table**: Separate company information
4. **Deal Pipeline Table**: Track deals through stages
5. **Notes Table**: Separate table for detailed notes with timestamps
6. **Attachments Table**: Store files related to leads
7. **User Roles/Permissions**: Team collaboration features

---

This ER diagram follows database normalization best practices (3NF) and provides efficient indexing for common query patterns in a CRM system.
