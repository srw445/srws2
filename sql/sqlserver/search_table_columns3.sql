declare @cur_db nvarchar(max)
declare @query nvarchar(max)
declare @search_table nvarchar(max)
declare @search_column nvarchar(max)
set @cur_db = ''
set @query = ''

/* ****************************** 
 検索条件
 ****************************** */
set @search_table = '%TEST%'
set @search_column = '%'

IF OBJECT_ID('tempdb..#WK_DB_SEARCH','U') IS NOT NULL
DROP TABLE [#WK_DB_SEARCH];
CREATE TABLE [#WK_DB_SEARCH]
(
	 [DB]     NVARCHAR(250)
	,[TABLE]  NVARCHAR(250)
	,[COLUMN] NVARCHAR(250)
)

declare cur_db cursor for
select name
from sys.databases
where name not in ('master','tempdb','model','msdb')
and name not in ('TEST1' ,'TEST2' ,'TEST3') -- 除外するデータベースを指定
and name not like '[0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9]_%' -- 年月日で始まるデータベースを除外

open cur_db
fetch next from cur_db
into @cur_db

while @@FETCH_STATUS = 0
begin
	set @query = @query + 'use [' + @cur_db + '];';
	set @query = @query + 'insert into #WK_DB_SEARCH ([DB] ,[TABLE] ,[COLUMN])';
	set @query = @query + 'select DB_NAME() as [DB], t.name as [TABLE], c.name as [COLUMN] ';
	set @query = @query + 'from sys.tables as t ';
	set @query = @query + 'inner join sys.columns as c ';
	set @query = @query + 'on t.object_id = c.object_id ';
	set @query = @query + 'where t.name like ''' + @search_table + ''' ';
	set @query = @query + 'and c.name like ''' + @search_column + ''' ';
	fetch next from cur_db
	into @cur_db
end
close cur_db
deallocate cur_db

print(@query)
exec(@query)

SELECT *
FROM [#WK_DB_SEARCH];

