// Task 1 

- Eloquent Query 

$postsCount = Post::select('user_id')
    ->selectRaw('COUNT(*) as post_count')
    ->where('created_at', '>=', Carbon::now()->subDays(30))
    ->groupBy('user_id')
    ->get();

------------------------------------------


- SQL Query

select `user_id`, COUNT(*) as post_count
from `posts`
where `created_at` >= '2025-08-31 19:00:00'
group by `user_id`;

-------------------------------------------


// Task 2 

- Eloquent Query

$users = User::withCount('posts')
    ->having('posts_count', '>', 50)
    ->get();


-------------------------------------------


- SQL Query  (Subquery)

select `users`.*, (
    select count(*) from `posts`
    where `posts`.`user_id` = `users`.`id`
) as `posts_count`
from `users`
having `posts_count` > 50;

--------------------------------------------

- Used Factory to make feak data to insert it in the database by Seeder for Testing 

- The relational 

- User have many posts -> hasMany

- every post have user -> belongs to 
---------------------------------------------


