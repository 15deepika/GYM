var app=angular.module('gymApp',[]);
app.controller('gymCtrl',function($scope,$http){
$http.get('api/members.php').then(function(res){
$scope.members=res.data;
}, function(){
$http.get('../api/members.php').then(function(res){
$scope.members=res.data;
});
});
});
