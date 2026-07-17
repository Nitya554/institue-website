//PRACTICAL-12,Implement BFS algorithm.
//230450131006,Bhagat Mehjabin
#include<stdio.h>

int g[50][50],queue[50],visited[50];
int front=0,rear=-1;

void enqueue(int v){
	queue[++rear]=v;
}
int dequeue(){
	return queue[front++];
}
int  isempty(){
	return front>rear;
}
void bfs(int start,int n){
	int i;
	for(i=0; i<n; i++){
		visited[i]=0;
	}
	enqueue(start);
	visited[start]=1;
	printf("bfs traversal is:");
	while (!isempty()){
		int u=dequeue();
		printf("%d ",u);
		for(i=0; i<n; i++){
			if(g[u][i]==1 && visited[i]==0)
			{
				enqueue(i);
				visited[i]=1;
			}
		}
	}
	printf("\n");
}
int main(){
	int n,i,j,start;
	
	printf("Enter number of vertices: ");
    	scanf("%d", &n);
	printf("enter the graph in form of matrix:\n");
	for(i=0; i<n; i++){
		for(j=0; j<n; j++){
			scanf("%d",&g[i][j]);	
		}
	}
	printf("enter the starting vertex:");
	scanf(" %d",&start);
	bfs(start,n);
	return 0;
}
