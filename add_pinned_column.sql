-- Add is_pinned column to community_blog_tbl
ALTER TABLE community_blog_tbl ADD COLUMN is_pinned TINYINT(1) DEFAULT 0;

-- Add index for better performance when filtering pinned posts
CREATE INDEX idx_is_pinned ON community_blog_tbl(is_pinned);

-- Note: The table uses 'blog_id' as the primary key, not 'id'
