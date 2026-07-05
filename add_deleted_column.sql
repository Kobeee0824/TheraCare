-- Add is_deleted column to community_blog_tbl
ALTER TABLE community_blog_tbl ADD COLUMN is_deleted TINYINT(1) DEFAULT 0;

-- Add index for better performance when filtering deleted posts
CREATE INDEX idx_is_deleted ON community_blog_tbl(is_deleted);

-- Note: The table uses 'blog_id' as the primary key, not 'id'
