#include<stdio.h>
#include<conio.h>

int color[50],stack[50],pre[50],dis[50],G[50][50],f[50];
int top=-1,time;

void push(int v){
	stack[++top]=v;	
}
int pop(){
	return stack[top--];	
}
int isempty(){
	return top=-1;
}
void dfs_visit(int u,int n){
	int v,i;
	color[u]=1;//gray,discover
	time++;
	dis[u]=time;
	for(i=0; i<n; i++){
		if(G[u][i]==1 && color[i]==0){
		pre[v]=u;
		dfs_visit(v,n);}
	}
	color[u]=2;
	time=time+1;
	f[u]=time;
}
void dfs(){
	int v,i,n;
	for(i=0; i<n; i++){
		color[i]=0;//white
		pre[i]=-1;//nill
	}
	time=0;
	for(i=0; i<n; i++){
		if(color[start]==0)
		dfs_visit(start,n);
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
	dfs(start,n);
	printf("\nVertex\ndiscovery\tfinish\tParent\n");
	for (i = 0; i < n; i++) {
       	printf("%d\t%d\t\t%d\n", i, dis[i], pre[i],f[i]);
    	}
	return 0;
}
