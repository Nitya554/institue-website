//PRACTICAL-11,Implement Kruskal’s algorithm
//230450131006,Bhagat Mehjabin
#include <stdio.h>
	int main() {
	int n, e;
	int u[50],v[50],w[50];   // edge lists
	int parent[50];
	int i,j,k,temp,a,b,ne=0,mincost=0;
	printf("Enter number of vertices: ");
	scanf("%d", &n);
	printf("Enter number of edges: ");
	scanf("%d", &e);
	printf("Enter edges (startingv,ending,weight):\n");
	for (i=0;i<e;i++) {
	scanf("%d %d %d", &u[i], &v[i], &w[i]);
	}
	// sort edges by weight (simple bubble sort)
	for(i=0;i<e-1;i++){
		for(j=i+1;j<e;j++){
			if (w[i]>w[j]) {
              		temp = w[i]; w[i] = w[j]; w[j] = temp;
              		temp = u[i]; u[i] = u[j]; u[j] = temp;
                		temp = v[i]; v[i] = v[j]; v[j] = temp;
            		}
        	}
    	}

	// initialize parent array
	for(i=1;i<n;i++) 
	parent[i]=i;
	printf("Edges in Minimum Spanning Tree:\n");
	for(k=0;k<e && ne<n-1;k++){
       	a=u[k];
       	b=v[k];

		// find root of a
       	i=a;
        	while(parent[i]!=i)
		i=parent[i];
        	a=i;

       	// find root of b
        	i = b;
        	while (parent[i] != i) 
		i = parent[i];
        	b = i;

       	if (a != b) {
            	printf("%d - %d (weight %d)\n",u[k],v[k],w[k]);
            	ne++;
            	mincost += w[k];
            	parent[b] = a;  // union
        	}
    	}
	printf("Minimum cost = %d\n", mincost);
	return 0;
}

