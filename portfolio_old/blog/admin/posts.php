<?php include 'update_visitors.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
</head>
<body>
<?php include 'fetch_visitors.php'; ?>
<div class="container-fluid">
    <div class="card col-md-12">
        <div class="card-body">
            <div class="col-md-12">
                <button type="button" class="btn btn-primary btn-sm btn-block col-sm-2" id="new_post"><i class="fa fa-plus"></i> New Post</button>
            </div>
            <br>
            <div class="col-md-12">
                <table class="table table-bordered" id="post-tbl">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Title</th>
                            <th class="text-center">Category</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $('#new_post').click(function(){
            location.replace('index.php?page=manage_post')
        })
        window.load_tbl = function(){
            $('#post-tbl').dataTable().fnDestroy();
            $('#post-tbl tbody').html('<tr><td colspan="5" class="text-center">Please Wait...</td></tr>')
            $.ajax({
                url:'ajax.php?action=load_post',
                success:function(resp){
                    if(typeof resp != undefined){
                        resp = JSON.parse(resp)
                        if(Object.keys(resp).length > 0){
                            $('#post-tbl tbody').html('')
                            var i = 1;
                            Object.keys(resp).map(k=>{
                                var tr = $('<tr></tr>')
                                tr.append('<td class="text-center">'+(i++)+'</td>')
                                tr.append('<td>'+resp[k].title+'</td>')
                                tr.append('<td>'+resp[k].category+'</td>')
                                tr.append('<td>'+(resp[k].status == 0 ? 'For Review' : "Published")+'</td>')
                                var actionBtns = '<center>';
                                actionBtns += '<button class="btn btn-info btn-sm edit_post" data-id="'+resp[k].id+'"><i class="fa fa-edit"></i> Edit</button>';
                                actionBtns += '<button class="btn btn-info btn-sm preview_post" data-id="'+resp[k].id+'"><i class="fa fa-eye"></i> Preview</button><br>';
                                if(resp[k].status == 0) {
                                    actionBtns += '<button class="btn btn-primary btn-sm publish_post" data-id="'+resp[k].id+'"><i class="fa fa-check"></i> Publish</button>';
                                } else {
                                    actionBtns += '<button class="btn btn-danger btn-sm unpublish_post" data-id="'+resp[k].id+'"><i class="fa fa-times"></i> Unpublish</button>';
                                }
                                actionBtns += '<button class="btn btn-danger btn-sm remove_post" data-id="'+resp[k].id+'"><i class="fa fa-trash"></i> Delete</button>';
                                actionBtns += '</center>';
                                tr.append('<td>'+actionBtns+'</td>')
                                $('#post-tbl tbody').append(tr)
                            })
                        }else{
                            $('#post-tbl tbody').html('<tr><td colspan="5" class="text-center">No Data...</td></tr>')
                        }
                    }
                },
                complete:function(){
                    $('#post-tbl').dataTable()
                    manage_post();
                }
            })
        }
        function manage_post(){
            $('.edit_post').click(function(){
                location.replace('index.php?page=manage_post&id='+$(this).attr('data-id'))
            })
            $('.preview_post').click(function(){
                location.replace('index.php?page=preview_post&id='+$(this).attr('data-id'))
            })
            $('.remove_post').click(function(){
                _conf("Are you sure to delete this data?",'remove_post',[$(this).attr('data-id')])
            })
            $('.publish_post').click(function(){
                _conf("Are you sure to Publish this data?",'publish_post',[$(this).attr('data-id')])
            })
            $('.unpublish_post').click(function(){
                _conf("Are you sure to Unpublish this data?",'unpublish_post',[$(this).attr('data-id')])
            })
        }
        function remove_post($id){
            start_load()
            $.ajax({
                url:'ajax.php?action=remove_post',
                method:'POST',
                data:{id:$id},
                success:function(resp){
                    if(resp == 1){
                        alert_toast("Data successfully deleted.",'success');
                        $('.modal').modal('hide')
                        load_tbl()
                        end_load();
                    }
                }
            })
        }
        function publish_post($id){
            start_load()
            $.ajax({
                url:'ajax.php?action=publish_post',
                method:'POST',
                data:{id:$id},
                success:function(resp){
                    if(resp == 1){
                        alert_toast("Data successfully published.",'success');
                        $('.modal').modal('hide')
                        load_tbl()
                        end_load();
                    }
                }
            })
        }
        function unpublish_post($id){
            start_load()
            $.ajax({
                url:'ajax.php?action=unpublish_post',
                method:'POST',
                data:{id:$id},
                success:function(resp){
                    if(resp == 1){
                        alert_toast("Data successfully unpublished.",'success');
                        $('.modal').modal('hide')
                        load_tbl()
                        end_load();
                    }
                }
            })
        }
        $(document).ready(function(){
            load_tbl()
        })
    </script>
</div>
<style type="text/css">
    td button{
        margin:10px !important;
    }
    td {
        vertical-align: middle !important;
    }
</style>
</body>
</html>
