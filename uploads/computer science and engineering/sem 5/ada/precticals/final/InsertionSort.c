#include<stdio.h> 
#include<sys/time.h> 
int method1(int[],int); 
int main() 
{ 
	int a[100],n,i,t1,t2; 
	printf("Enter The number of elements in Array: "); 
	scanf("%d",&n); 
	printf("Enter the values: "); 
	for(i=0;i<n;i++) 
	{ 
		scanf("%d",&a[i]); 
	} 
	struct timeval tt; 
	struct timezone tz; 
	gettimeofday(&tt,&tz); 
	t1=tt.tv_usec; 
	method1(a,n); 
	gettimeofday(&tt,&tz); 
	t2=tt.tv_usec; 
	printf("Time taken by Insertion sort = %d \n",t2-t1); 
	return 1; 
} 
int method1(int a[],int n) 
{ 
	int i,j,temp; 
	for(i=1;i<n;i++) 
	{ 
		temp=a[i]; 
		j=i-1; 
		while(j>=0 && a[j]>temp) 
		{ 
			a[j+1]=a[j]; 
			j--; 
		} 
		a[j+1]=temp; 
	} 
	printf("The sorted Array is :"); 
	for(i=0;i<n;i++) 
	{ 
		printf(" %d ",a[i]); 
	} 
	printf("\n"); 
}

